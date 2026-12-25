<?php

namespace App\Models\Concerns;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

/**
 * Mengisi slug dari judul/nama dan memastikan slug selalu unik.
 * Jika slug sudah dipakai record lain, tambahkan akhiran angka (-2, -3, ...).
 */
trait HasUniqueSlug
{
    public static function bootHasUniqueSlug(): void
    {
        static::saving(function (Model $model) {
            $slug = trim((string) $model->getAttribute('slug'));

            if ($slug === '') {
                $slug = Str::slug((string) $model->getAttribute($model->slugSourceColumn()));
            }

            $slug = trim(Str::limit($slug, 240, ''), '-');

            if ($slug === '') {
                $slug = 'konten';
            }

            $baseSlug = $slug;
            $number = 2;

            while (self::slugIsUsed($model, $slug)) {
                $slug = $baseSlug.'-'.$number;
                $number++;
            }

            $model->setAttribute('slug', $slug);
        });
    }

    /**
     * Nama kolom yang menjadi sumber slug (di-override model bila perlu).
     */
    protected function slugSourceColumn(): string
    {
        return 'name';
    }

    private static function slugIsUsed(Model $model, string $slug): bool
    {
        $query = $model->newQuery()->where('slug', $slug);

        if ($model->exists) {
            $query->where('id', '!=', $model->getKey());
        }

        return $query->exists();
    }
}
