<?php

namespace App\Models\Concerns;

use App\Services\ImageUploadService;

trait HasPublicImage
{
    public static function bootHasPublicImage(): void
    {
        static::deleting(function ($model) {
            $col = $model->imageColumn();
            if (! empty($model->{$col})) {
                ImageUploadService::delete($model->{$col});
            }
        });
    }

    public function imageColumn(): string
    {
        return property_exists($this, 'imageAttribute') ? $this->imageAttribute : 'gambar';
    }

    public function getImageUrlAttribute(): ?string
    {
        $col = $this->imageColumn();
        return ImageUploadService::resolveUrl($this->{$col} ?? null, $this->updated_at ?? null);
    }
}
