<?php

namespace App\Http\Controllers\Concerns;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

/**
 * Gestion des images stockées sur le disque "public" :
 * seul le chemin relatif est enregistré en base.
 */
trait ManagesImages
{
    /**
     * Retourne les données validées avec le chemin de l'image à jour
     * (nouvelle image téléversée, image supprimée, ou inchangée).
     */
    protected function withUploadedImage(Request $request, array $data, string $directory, ?Model $model = null): array
    {
        unset($data['image'], $data['remove_image']);

        if ($request->hasFile('image')) {
            $this->deleteImage($model);
            $data['image'] = $request->file('image')->store($directory, 'public');
        } elseif ($model !== null && $request->boolean('remove_image')) {
            $this->deleteImage($model);
            $data['image'] = null;
        }

        return $data;
    }

    protected function deleteImage(?Model $model): void
    {
        if ($model?->image) {
            Storage::disk('public')->delete($model->image);
        }
    }
}
