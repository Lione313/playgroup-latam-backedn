<?php


namespace App\Services\Interfaces;

use Illuminate\Http\UploadedFile;

interface IImageUploadService
{
    public function upload(UploadedFile $file, string $folder = 'products'): string;
    public function delete(string $path): bool;
    public function update(UploadedFile $file, ?string $oldPath, string $folder = 'products'): string;
}