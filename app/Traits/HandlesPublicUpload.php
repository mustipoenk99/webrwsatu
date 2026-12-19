<?php

namespace App\Traits;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

trait HandlesPublicUpload
{
    /**
     * Unggah file baru ke disk 'public' dan hapus file lama secara aman jika ada.
     */
    protected function replacePublicFile(?UploadedFile $newFile, ?string $oldPath, string $directory): ?string
    {
        if (!$newFile) {
            return $oldPath;
        }

        $this->deletePublicFile($oldPath);

        return $newFile->store($directory, 'public');
    }

    /**
     * Hapus file dari disk 'public' (abaikan aset statis di public/assets/).
     */
    protected function deletePublicFile(?string $path): void
    {
        if (!$path || str_starts_with($path, 'assets/')) {
            return;
        }

        if (Storage::disk('public')->exists($path)) {
            Storage::disk('public')->delete($path);
        }
    }
}
