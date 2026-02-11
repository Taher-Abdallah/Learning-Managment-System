<?php

namespace App\Livewire\Traits;

trait HandlesCourseThumbnail
{
    protected function handleThumbnail()
    {
        if (!$this->basicInfo->thumbnail) {
            return $this->course->thumbnail;
        }

        if ($this->course->thumbnail && file_exists(public_path($this->course->thumbnail))) {
            unlink(public_path($this->course->thumbnail));
        }

        return $this->uploadFile($this->basicInfo->thumbnail, 'Uploads/courses');
    }
}
