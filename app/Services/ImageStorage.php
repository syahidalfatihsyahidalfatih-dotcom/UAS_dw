<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

/**
 * Menyimpan dan menghapus gambar unggahan pada disk default Laravel.
 */
class ImageStorage
{
    private function disk(): string
    {
        return config('filesystems.default');
    }

    public function store(UploadedFile $file, string $folder): string
    {
        return $file->store($folder, $this->disk());
    }

    /**
     * Ganti gambar lama dengan yang baru dan hapus file lama bila dikelola aplikasi.
     */
    public function replace(?string $oldPath, ?UploadedFile $file, string $folder): ?string
    {
        if ($file === null) {
            return $oldPath;
        }

        $newPath = $this->store($file, $folder);

        if ($newPath !== $oldPath) {
            $this->delete($oldPath);
        }

        return $newPath;
    }

    public function delete(?string $path): void
    {
        if ($path === null || $path === '' || str_starts_with($path, 'samples/')) {
            return;
        }

        Storage::disk($this->disk())->delete($path);
    }
}
