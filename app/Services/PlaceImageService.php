<?php

namespace App\Services;

use App\Models\Place;
use App\Models\PlaceImage;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class PlaceImageService
{
    public function storeThumbnail(?UploadedFile $file): ?string
    {
        if (! $file) {
            return null;
        }

        return $file->storeAs('places/thumbnails', $this->storedName($file), 'public');
    }

    public function storeGalleryImages(Place $place, array $files): void
    {
        $sortOrder = (int) $place->images()->max('sort_order');

        foreach ($files as $file) {
            if (! $file instanceof UploadedFile) {
                continue;
            }

            $sortOrder++;
            $path = $file->storeAs('places/gallery', $this->storedName($file), 'public');

            $place->images()->create([
                'image_path' => $path,
                'sort_order' => $sortOrder,
            ]);
        }
    }

    private function storedName(UploadedFile $file): string
    {
        $extension = strtolower($file->extension() ?: 'bin');

        return Str::uuid().'.'.$extension;
    }

    public function deleteFile(?string $path): void
    {
        if (! $path || str_starts_with($path, 'http')) {
            return;
        }

        Storage::disk('public')->delete($path);
    }

    public function deleteGalleryImage(PlaceImage $image): void
    {
        $this->deleteFile($image->image_path);
        $image->delete();
    }

    public function deletePlaceAssets(Place $place): void
    {
        $this->deleteFile($place->thumbnail);

        foreach ($place->images as $image) {
            $this->deleteFile($image->image_path);
        }
    }
}
