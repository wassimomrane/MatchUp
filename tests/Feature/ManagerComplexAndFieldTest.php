<?php

namespace Tests\Feature;

use App\Models\Complex;
use App\Models\Field;
use App\Models\Sport;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ManagerComplexAndFieldTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Image PNG 1x1 valide (l'extension GD n'est pas requise).
     */
    private function png(string $name): UploadedFile
    {
        return UploadedFile::fake()->createWithContent(
            str_replace('.jpg', '.png', $name),
            base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mNkYAAAAAYAAjCB0C8AAAAASUVORK5CYII=')
        );
    }

    private function manager(): User
    {
        return User::factory()->create(['role' => 'manager']);
    }

    private function complexFor(User $manager, array $attributes = []): Complex
    {
        return Complex::create($attributes + [
            'manager_id' => $manager->id,
            'name' => 'Complexe '.fake()->unique()->word(),
            'address' => 'Route de Tunis',
            'city' => 'Sfax',
            'phone' => '74123456',
            'is_approved' => true,
        ]);
    }

    public function test_manager_can_create_a_complex_with_a_cover_image(): void
    {
        Storage::fake('public');
        $manager = $this->manager();

        $response = $this->actingAs($manager)->post(route('manager.complexes.store'), [
            'name' => 'Sfax Padel Center',
            'address' => 'Route de Soukra Km 5',
            'city' => 'Sfax',
            'phone' => '74 111 222',
            'description' => 'Complexe de padel couvert.',
            'image' => $this->png('cover.jpg'),
        ]);

        $complex = Complex::firstWhere('name', 'Sfax Padel Center');

        $response->assertRedirect(route('manager.complexes.show', $complex))
            ->assertSessionHas('success');
        $this->assertSame($manager->id, $complex->manager_id);
        $this->assertFalse($complex->is_approved);
        $this->assertStringStartsWith('complexes/', $complex->image);
        Storage::disk('public')->assertExists($complex->image);
    }

    public function test_replacing_and_deleting_a_complex_removes_old_images(): void
    {
        Storage::fake('public');
        $manager = $this->manager();
        $oldPath = $this->png('old.jpg')->store('complexes', 'public');
        $complex = $this->complexFor($manager, ['image' => $oldPath]);

        $this->actingAs($manager)->put(route('manager.complexes.update', $complex), [
            'name' => $complex->name,
            'address' => $complex->address,
            'city' => $complex->city,
            'phone' => $complex->phone,
            'image' => $this->png('new.jpg'),
        ])->assertRedirect(route('manager.complexes.show', $complex));

        $newPath = $complex->fresh()->image;
        Storage::disk('public')->assertMissing($oldPath);
        Storage::disk('public')->assertExists($newPath);

        $this->actingAs($manager)->delete(route('manager.complexes.destroy', $complex))
            ->assertRedirect(route('manager.complexes.index'));

        Storage::disk('public')->assertMissing($newPath);
        $this->assertModelMissing($complex);
    }

    public function test_manager_cannot_touch_another_managers_complex(): void
    {
        $owner = $this->manager();
        $intruder = $this->manager();
        $complex = $this->complexFor($owner);

        $this->actingAs($intruder)->get(route('manager.complexes.edit', $complex))->assertForbidden();
        $this->actingAs($intruder)->put(route('manager.complexes.update', $complex), [])->assertForbidden();
        $this->actingAs($intruder)->delete(route('manager.complexes.destroy', $complex))->assertForbidden();
        $this->actingAs($intruder)->get(route('manager.complexes.fields.create', $complex))->assertForbidden();

        $this->assertModelExists($complex);
    }

    public function test_complex_name_must_be_unique_but_ignores_itself_on_update(): void
    {
        $manager = $this->manager();
        $this->complexFor($manager, ['name' => 'Arena']);
        $complex = $this->complexFor($manager, ['name' => 'Stadium']);

        $payload = ['address' => 'Rue 1', 'city' => 'Sfax', 'phone' => '74123456'];

        $this->actingAs($manager)
            ->put(route('manager.complexes.update', $complex), $payload + ['name' => 'Arena'])
            ->assertSessionHasErrors(['name' => 'Un complexe portant ce nom existe déjà.']);

        $this->actingAs($manager)
            ->put(route('manager.complexes.update', $complex), $payload + ['name' => 'Stadium'])
            ->assertSessionHasNoErrors();
    }

    public function test_validation_messages_are_in_french(): void
    {
        $this->actingAs($this->manager())
            ->post(route('manager.complexes.store'), [])
            ->assertSessionHasErrors(['name' => 'Le champ nom du complexe est obligatoire.']);
    }

    public function test_manager_can_create_update_and_delete_a_field(): void
    {
        Storage::fake('public');
        $manager = $this->manager();
        $complex = $this->complexFor($manager);
        $sport = Sport::create(['name' => 'Padel']);

        $this->actingAs($manager)->post(route('manager.complexes.fields.store', $complex), [
            'sport_id' => $sport->id,
            'name' => 'Court 1',
            'surface_type' => 'Gazon synthétique',
            'is_indoor' => '1',
            'default_hourly_rate' => '60.00',
            'image' => $this->png('court.jpg'),
        ])->assertSessionHasNoErrors();

        $field = $complex->fields()->firstOrFail();
        $this->assertTrue($field->is_indoor);
        $this->assertFalse($field->is_active);
        Storage::disk('public')->assertExists($field->image);

        $this->actingAs($manager)->put(route('manager.fields.update', $field), [
            'sport_id' => $sport->id,
            'name' => 'Court Central',
            'surface_type' => 'Gazon synthétique',
            'is_active' => '1',
            'default_hourly_rate' => '75',
            'remove_image' => '1',
        ])->assertRedirect(route('manager.fields.show', $field));

        $field->refresh();
        $this->assertSame('Court Central', $field->name);
        $this->assertTrue($field->is_active);
        $this->assertNull($field->image);

        $this->actingAs($manager)->delete(route('manager.fields.destroy', $field))
            ->assertRedirect(route('manager.complexes.show', $complex));
        $this->assertModelMissing($field);
    }

    public function test_another_manager_cannot_edit_a_field(): void
    {
        $complex = $this->complexFor($this->manager());
        $field = Field::create([
            'complex_id' => $complex->id,
            'sport_id' => Sport::create(['name' => 'Tennis'])->id,
            'name' => 'Court A',
            'surface_type' => 'Terre battue',
            'default_hourly_rate' => 40,
        ]);

        $this->actingAs($this->manager())->get(route('manager.fields.edit', $field))->assertForbidden();
    }

    public function test_non_numeric_ids_do_not_match_routes(): void
    {
        $this->actingAs($this->manager())->get('/manager/complexes/abc')->assertNotFound();
    }
}
