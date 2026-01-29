<?php

namespace App\Services;

use App\Services\Interfaces\IImageUploadService;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class ImageUploadService implements IImageUploadService
{
    public function upload(UploadedFile $file, string $folder = 'products'): string
    {
        $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
        $path = $file->storeAs($folder, $filename, 'public');

        return $path;
    }

    public function delete(string $path): bool
    {
        if (Storage::disk('public')->exists($path)) {
            return Storage::disk('public')->delete($path);
        }
        
        return false;
    }

    public function update(UploadedFile $file, ?string $oldPath, string $folder = 'products'): string
{
    if ($oldPath) {
        $this->delete($oldPath);
    }

    return $this->upload($file, $folder);
}
}