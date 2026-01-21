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
}
