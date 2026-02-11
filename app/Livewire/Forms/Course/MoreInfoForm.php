<?php

namespace App\Livewire\Forms\Course;

use Livewire\Form;

class MoreInfoForm extends Form
{
    public $capacity = '';
    public $duration = '';
    public $category_id = '';
    public $level_id = '';
    public $language_id = '';
    public $qna = false;
    public $certificate = false;
    public $others = false;

    public function rules(): array
    {
        return [
            'duration' => 'required|numeric|min:1',
            'category_id' => 'required|exists:categories,id',
            'level_id' => 'required|exists:course_levels,id',
            'language_id' => 'required|exists:course_languages,id',
        ];
    }

    public function getData(): array
    {
        return [
            'capacity' => $this->capacity,
            'duration' => $this->duration,
            'category_id' => $this->category_id,
            'level_id' => $this->level_id,
            'language_id' => $this->language_id,
            'qna' => $this->qna,
            'certificate' => $this->certificate,
        ];
    }

    public function fill($course): void
    {
        $this->capacity = $course->capacity ?? '';
        $this->duration = $course->duration ?? '';
        $this->category_id = $course->category_id ?? '';
        $this->level_id = $course->level_id ?? '';
        $this->language_id = $course->language_id ?? '';
        $this->qna = $course->qna ?? false;
        $this->certificate = $course->certificate ?? false;
        $this->others = $course->others ?? false;
    }
}
