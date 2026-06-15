<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class FileUploadService
{
    /**
     * Upload a video file.
     *
     * @param UploadedFile $file
     * @return string Path to the uploaded file
     */
    public function uploadVideo(UploadedFile $file): string
    {
        $this->validateVideo($file);
        
        $filename = time() . '_' . Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)) . '.' . $file->getClientOriginalExtension();
        
        return $file->storeAs('courses/videos', $filename, 'public');
    }

    /**
     * Upload a PDF file.
     *
     * @param UploadedFile $file
     * @return string Path to the uploaded file
     */
    public function uploadPdf(UploadedFile $file): string
    {
        $this->validatePdf($file);
        
        $filename = time() . '_' . Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)) . '.pdf';
        
        return $file->storeAs('courses/pdfs', $filename, 'public');
    }

    /**
     * Upload an image file (thumbnail, course cover, etc.).
     *
     * @param UploadedFile $file
     * @param string $folder
     * @return string Path to the uploaded file
     */
    public function uploadImage(UploadedFile $file, string $folder = 'courses/images'): string
    {
        $this->validateImage($file);
        
        $filename = time() . '_' . Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)) . '.' . $file->getClientOriginalExtension();
        
        return $file->storeAs($folder, $filename, 'public');
    }

    /**
     * Upload a course thumbnail.
     *
     * @param UploadedFile $file
     * @return string Path to the uploaded file
     */
    public function uploadThumbnail(UploadedFile $file): string
    {
        return $this->uploadImage($file, 'courses/thumbnails');
    }

    /**
     * Delete a file from storage.
     *
     * @param string|null $path
     * @return bool
     */
    public function deleteFile(?string $path): bool
    {
        if (!$path || str_starts_with($path, 'http')) {
            return false;
        }

        return Storage::disk('public')->delete($path);
    }

    /**
     * Get the full URL of a file.
     *
     * @param string|null $path
     * @return string|null
     */
    public function getFileUrl(?string $path): ?string
    {
        if (!$path) {
            return null;
        }

        if (str_starts_with($path, 'http')) {
            return $path;
        }

        return Storage::disk('public')->url($path);
    }

    /**
     * Get file size in human-readable format.
     *
     * @param string $path
     * @return string
     */
    public function getFileSize(string $path): string
    {
        if (str_starts_with($path, 'http')) {
            return 'N/A';
        }

        $bytes = Storage::disk('public')->size($path);
        
        return $this->formatBytes($bytes);
    }

    /**
     * Validate video file.
     *
     * @param UploadedFile $file
     * @throws \Illuminate\Validation\ValidationException
     */
    private function validateVideo(UploadedFile $file): void
    {
        $allowedMimes = ['video/mp4', 'video/mpeg', 'video/quicktime', 'video/x-msvideo', 'video/webm'];
        $maxSize = 500 * 1024 * 1024; // 500 MB

        if (!in_array($file->getMimeType(), $allowedMimes)) {
            throw \Illuminate\Validation\ValidationException::withMessages([
                'content_file' => 'Le fichier doit être une vidéo (MP4, MPEG, MOV, AVI, WEBM).'
            ]);
        }

        if ($file->getSize() > $maxSize) {
            throw \Illuminate\Validation\ValidationException::withMessages([
                'content_file' => 'La vidéo ne peut pas dépasser 500 Mo.'
            ]);
        }
    }

    /**
     * Validate PDF file.
     *
     * @param UploadedFile $file
     * @throws \Illuminate\Validation\ValidationException
     */
    private function validatePdf(UploadedFile $file): void
    {
        $maxSize = 50 * 1024 * 1024; // 50 MB

        if ($file->getMimeType() !== 'application/pdf') {
            throw \Illuminate\Validation\ValidationException::withMessages([
                'content_file' => 'Le fichier doit être un PDF.'
            ]);
        }

        if ($file->getSize() > $maxSize) {
            throw \Illuminate\Validation\ValidationException::withMessages([
                'content_file' => 'Le PDF ne peut pas dépasser 50 Mo.'
            ]);
        }
    }

    /**
     * Validate image file.
     *
     * @param UploadedFile $file
     * @throws \Illuminate\Validation\ValidationException
     */
    private function validateImage(UploadedFile $file): void
    {
        $allowedMimes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
        $maxSize = 5 * 1024 * 1024; // 5 MB

        if (!in_array($file->getMimeType(), $allowedMimes)) {
            throw \Illuminate\Validation\ValidationException::withMessages([
                'thumbnail' => 'L\'image doit être au format JPG, PNG, GIF ou WEBP.'
            ]);
        }

        if ($file->getSize() > $maxSize) {
            throw \Illuminate\Validation\ValidationException::withMessages([
                'thumbnail' => 'L\'image ne peut pas dépasser 5 Mo.'
            ]);
        }
    }

    /**
     * Format bytes to human-readable size.
     *
     * @param int $bytes
     * @param int $precision
     * @return string
     */
    private function formatBytes(int $bytes, int $precision = 2): string
    {
        $units = ['B', 'KB', 'MB', 'GB', 'TB'];

        for ($i = 0; $bytes > 1024 && $i < count($units) - 1; $i++) {
            $bytes /= 1024;
        }

        return round($bytes, $precision) . ' ' . $units[$i];
    }
}
