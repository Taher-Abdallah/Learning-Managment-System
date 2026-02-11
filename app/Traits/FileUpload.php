<?php

namespace App\Traits;

use Illuminate\Http\UploadedFile;

Trait FileUpload
{
    public function uploadFile(UploadedFile $file, $directory = 'uploads'): string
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

        if (file_exists(public_path($path)) && is_file(public_path($path))) {
            unlink(public_path($path));
        }
    }
}
