<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

class SampleImageSeeder extends Seeder
{
    /**
     * Salin gambar contoh ke disk default dengan path yang tersimpan di database.
     */
    public function run(): void
    {
        $sourceDirectory = __DIR__.'/images';
        $files = glob($sourceDirectory.'/*') ?: [];

        foreach ($files as $sourcePath) {
            if (! is_file($sourcePath)) {
                continue;
            }

            Storage::put('samples/'.basename($sourcePath), file_get_contents($sourcePath));
        }
    }
}
