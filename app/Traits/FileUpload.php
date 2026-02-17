<?php

namespace App\Traits;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;

Trait FileUpload
{
    public function uploadFile(UploadedFile|TemporaryUploadedFile $file, $directory = 'uploads'): string
    {
        // بنحدد اسم الملف
        $fileName = 'LMS-' . time() . '.' . $file->getClientOriginalExtension();

    

        $path = $file->storeAs($directory, $fileName, 'public');

        // بنرجع المسار عشان يتخزن في الداتابيز
        return '/storage/' . $path;
    }
    //delete file from the public folder
    public function deleteFile($path)
    {
        if (!$path) return;

        // نحول /storage/uploads/file.jpg
        // إلى uploads/file.jpg
        $cleanPath = str_replace('/storage/', '', $path);

        if (Storage::disk('public')->exists($cleanPath)) {
            Storage::disk('public')->delete($cleanPath);
        }
    }
}
