<?php

namespace App\Livewire\Forms\Course;

use Livewire\Form;
use App\Models\CourseChapterLesson;

class LessonForm extends Form
{
    public $lesson_chapter_id = '';
    public $lesson_title = '';
    public $lesson_description = '';
    public $lesson_video_storage = '';
    public $lesson_file_type = '';
    public $lesson_type = '';
    public $file_path = '';
    public $order = '';
    public $lesson_duration = '';
    public $is_preview = false;
    public $lesson_downloadable = false;
    public $lesson_status = true;

    public function rules(): array
    {
        return [
            'lesson_title' => 'required|min:3',
            'lesson_description' => 'required|min:3',
            'lesson_type' => 'required|in:lesson,live',
            'lesson_file_type' => 'required|in:video,audio,pdf,image',
            'lesson_video_storage' => 'required|in:' . implode(',', array_keys(config('lesson.video_storage'))),
            'lesson_duration' => 'nullable',
            'is_preview' => 'nullable|boolean',
            'lesson_downloadable' => 'nullable|boolean',
            'lesson_status' => 'nullable|boolean',
        ];
    }

    public function getData(int $courseId, int $chapterId): array
    {
        return [
            'title' => $this->lesson_title,
            'description' => $this->lesson_description,
            'chapter_id' => $chapterId,
            'course_id' => $courseId,
            'instructor_id' => auth()->id(),
            'file_path' => $this->file_path,
            'storage' => $this->lesson_video_storage,
            'file_type' => $this->lesson_file_type,
            'downloadable' => $this->lesson_downloadable ? 1 : 0,
            'is_preview' => $this->is_preview ? 1 : 0,
            'status' => $this->lesson_status ? 1 : 0,
            'lesson_type' => $this->lesson_type,
            'duration' => $this->lesson_duration,
        ];
    }

    public function fillFromLesson(CourseChapterLesson $lesson): void
    {
        $this->lesson_title = $lesson->title;
        $this->lesson_description = $lesson->description;
        $this->lesson_chapter_id = $lesson->chapter_id;
        $this->lesson_type = $lesson->lesson_type;
        $this->lesson_file_type = $lesson->file_type;
        $this->lesson_video_storage = $lesson->storage;
        $this->file_path = $lesson->file_path;
        $this->lesson_duration = $lesson->duration;
        $this->order = $lesson->order;
        $this->is_preview = (bool) $lesson->is_preview;
        $this->lesson_downloadable = (bool) $lesson->downloadable;
        $this->lesson_status = (bool) $lesson->status;
    }

    public function reset(...$properties): void
    {
        $this->lesson_title = '';
        $this->lesson_description = '';
        $this->lesson_type = '';
        $this->lesson_file_type = '';
        $this->lesson_video_storage = '';
        $this->file_path = '';
        $this->lesson_duration = '';
        $this->lesson_chapter_id = '';
        $this->is_preview = false;
        $this->lesson_downloadable = false;
        $this->lesson_status = true;
    }
}
