<?php

namespace App\Traits;

use Illuminate\Http\UploadedFile;

Trait FileUpload
{
    public function uploadFile(UploadedFile $file, $directory = 'uploads'): string
    {
        $fileName= 'LMS-' . time() . '.' . $file->getClientOriginalExtension();
        $file->move(public_path($directory), $fileName);

        return '/' . $directory . '/' . $fileName;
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
