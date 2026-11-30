<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Complex;
use App\Models\Field;
use App\Models\OpenMatch;
use App\Models\Sport;
use App\Models\TimeSlot;
use App\Models\User;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class BookingAndAdminTest extends TestCase
{
    use RefreshDatabase;

    private Field $field;

    private TimeSlot $slot;

    private string $date;

    protected function setUp(): void
    {
        parent::setUp();

        $complex = Complex::create([
            'manager_id' => User::factory()->create(['role' => 'manager'])->id,
            'name' => 'Sfax Arena',
            'address' => 'Route de Soukra',
            'city' => 'Sfax',
            'phone' => '74123456',
            'is_approved' => true,
        ]);

        $this->field = Field::create([
            'complex_id' => $complex->id,
            'sport_id' => Sport::create(['name' => 'Padel'])->id,
            'name' => 'Court 1',
            'surface_type' => 'Gazon',
            'default_hourly_rate' => 60,
            'is_active' => true,
        ]);

        $this->date = Carbon::today()->addDays(3)->toDateString();

        $this->slot = TimeSlot::create([
            'field_id' => $this->field->id,
            'day_of_week' => Carbon::parse($this->date)->dayOfWeekIso,
            'start_time' => '18:00:00',
            'end_time' => '19:30:00',
            'price' => 70,
        ]);
    }

    private function book(User $client): Booking
    {
        return $client->bookings()->create([
            'field_id' => $this->field->id,
            'timeslot_id' => $this->slot->id,
            'booking_date' => $this->date,
            'total_amount' => 70,
            'status' => 'confirmed',
            'payment_type' => 'on_site',
            'payment_status' => 'unpaid',
        ]);
    }

    public function test_dashboard_redirects_each_role(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'admin']))->get('/dashboard')->assertRedirect(route('admin.dashboard'));
        $this->actingAs(User::factory()->create(['role' => 'manager']))->get('/dashboard')->assertRedirect(route('manager.dashboard'));
        $this->actingAs(User::factory()->create())->get('/dashboard')->assertRedirect(route('client.complexes.index'));
    }

    public function test_client_can_book_a_free_slot_and_double_booking_is_rejected(): void
    {
        $payload = [
            'field_id' => $this->field->id,
            'timeslot_id' => $this->slot->id,
            'booking_date' => $this->date,
            'payment_type' => 'online',
        ];

        $this->actingAs(User::factory()->create())->post(route('client.bookings.store'), $payload)
            ->assertRedirect(route('client.bookings.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('bookings', ['timeslot_id' => $this->slot->id, 'payment_status' => 'paid', 'total_amount' => 70]);

        $this->actingAs(User::factory()->create())->post(route('client.bookings.store'), $payload)
            ->assertSessionHasErrors('timeslot_id');
    }

    public function test_booking_on_the_wrong_weekday_is_rejected(): void
    {
        $this->actingAs(User::factory()->create())->post(route('client.bookings.store'), [
            'field_id' => $this->field->id,
            'timeslot_id' => $this->slot->id,
            'booking_date' => Carbon::parse($this->date)->addDay()->toDateString(),
            'payment_type' => 'on_site',
        ])->assertSessionHasErrors(['timeslot_id' => "Ce créneau n'est pas proposé à la date choisie."]);
    }

    public function test_only_the_owner_can_cancel_a_booking(): void
    {
        $owner = User::factory()->create();
        $booking = $this->book($owner);

        $this->actingAs(User::factory()->create())
            ->delete(route('client.bookings.destroy', $booking))
            ->assertForbidden();

        $this->actingAs($owner)
            ->delete(route('client.bookings.destroy', $booking))
            ->assertSessionHas('success');

        $this->assertSame('cancelled', $booking->fresh()->status);
    }

    public function test_a_cancelled_slot_can_be_booked_again(): void
    {
        $this->book(User::factory()->create())->update(['status' => 'cancelled']);

        $this->actingAs(User::factory()->create())->post(route('client.bookings.store'), [
            'field_id' => $this->field->id,
            'timeslot_id' => $this->slot->id,
            'booking_date' => $this->date,
            'payment_type' => 'on_site',
        ])->assertSessionHasNoErrors()->assertRedirect(route('client.bookings.index'));

        $this->assertSame(1, Booking::where('status', 'confirmed')->count());
        $this->assertSame(1, Booking::where('status', 'cancelled')->count());
    }

    public function test_database_still_rejects_two_active_bookings_on_the_same_slot(): void
    {
        $this->book(User::factory()->create());

        $this->expectException(UniqueConstraintViolationException::class);

        $this->book(User::factory()->create());
    }

    public function test_concurrent_double_booking_returns_a_friendly_error(): void
    {
        // Simule une requête concurrente qui insère le créneau juste après la vérification applicative.
        Booking::creating(function (Booking $booking) {
            Booking::withoutEvents(fn () => Booking::create([
                ...$booking->getAttributes(),
                'user_id' => User::factory()->create()->id,
            ]));
        });

        $this->actingAs(User::factory()->create())->post(route('client.bookings.store'), [
            'field_id' => $this->field->id,
            'timeslot_id' => $this->slot->id,
            'booking_date' => $this->date,
            'payment_type' => 'on_site',
        ])->assertSessionHasErrors(['timeslot_id' => "Désolé, ce créneau horaire vient d'être réservé par un autre utilisateur."]);

        // L'insertion simulée partage ici la transaction de la requête et est donc annulée avec elle ;
        // une vraie requête concurrente serait validée dans sa propre transaction.
        $this->assertSame(0, Booking::where('user_id', auth()->id())->count());
    }

    public function test_bookings_page_renders_with_a_confirmed_booking(): void
    {
        $client = User::factory()->create();
        $this->book($client);

        $this->actingAs($client)->get(route('client.bookings.index'))
            ->assertOk()
            ->assertSee('Publier un match');
    }

    public function test_client_can_publish_an_open_match_only_from_own_booking(): void
    {
        $owner = User::factory()->create();
        $booking = $this->book($owner);
        $payload = ['booking_id' => $booking->id, 'title' => 'Il manque 2 joueurs', 'required_players' => 4, 'level' => 'all'];

        $this->actingAs(User::factory()->create())->post(route('client.matches.store'), $payload)->assertForbidden();

        $this->actingAs($owner)->post(route('client.matches.store'), $payload)
            ->assertRedirect(route('client.matches.index'));

        $match = OpenMatch::firstOrFail();
        $this->assertTrue($match->participants->contains($owner));

        $this->actingAs($owner)->post(route('client.matches.store'), $payload)
            ->assertSessionHasErrors(['booking_id' => 'Un match ouvert a déjà été publié pour cette réservation.']);
    }

    public function test_admin_can_approve_and_revoke_a_complex_but_managers_cannot(): void
    {
        $complex = $this->field->complex;
        $complex->update(['is_approved' => false]);
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($complex->manager)->patch(route('admin.complexes.approve', $complex))->assertForbidden();

        $this->actingAs($admin)->get(route('admin.complexes.index', ['status' => 'pending']))->assertOk()->assertSee('Sfax Arena');
        $this->actingAs($admin)->patch(route('admin.complexes.approve', $complex))->assertSessionHas('success');
        $this->assertTrue($complex->fresh()->is_approved);

        $this->actingAs($admin)->patch(route('admin.complexes.revoke', $complex))->assertSessionHas('warning');
        $this->assertFalse($complex->fresh()->is_approved);
    }

    public function test_unapproved_complexes_are_hidden_from_the_public(): void
    {
        $complex = $this->field->complex;

        $this->get(route('complexes.show', $complex))->assertOk()->assertSee('Court 1');
        $this->get(route('fields.show', $this->field))->assertOk();

        $complex->update(['is_approved' => false]);

        $this->get(route('complexes.show', $complex))->assertForbidden();
        $this->get(route('fields.show', $this->field))->assertForbidden();
        $this->actingAs($complex->manager)->get(route('complexes.show', $complex))->assertOk();
    }

    public function test_flash_messages_render_through_the_alert_component(): void
    {
        $this->withSession(['warning' => 'Attention, test du composant.'])
            ->get(route('client.complexes.index'))
            ->assertSee('Attention, test du composant.')
            ->assertSee('fa-triangle-exclamation', false);
    }
}
