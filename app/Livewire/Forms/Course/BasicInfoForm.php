<?php

namespace App\Livewire\Forms\Course;

use Livewire\Form;
use Livewire\Attributes\Validate;

class BasicInfoForm extends Form
{
    public $title ;

    public $slug ;

    public $price ;

    public $description ;

    public $seo_description ;

    public $demo_video_storage ;

    public $demo_video_source ;

    public $discount ;

    public $thumbnail;

    public function rules(): array
    {
        $rules = [
            'title' => 'required|min:5|max:255',
            'slug' => 'required|unique:courses,slug,' . $this->component->course->id,
            'price' => 'required|numeric|min:0',
            'description' => 'required|min:20',
            'seo_description' => 'required|min:20',
            'demo_video_storage' => 'required',
            'thumbnail' => 'nullable|image|max:2048',
        ];

        if (in_array($this->demo_video_storage, ['youtube', 'vimeo', 'external_link'])) {
            $rules['demo_video_source'] = 'required|url';
        }

        return $rules;
    }

    public function getData(): array
    {
        return [
            'title' => $this->title,
            'slug' => $this->slug,
            'price' => $this->price,
            'demo_video_storage' => $this->demo_video_storage,
            'demo_video_source' => $this->demo_video_source,
            'discount' => $this->discount,
            'description' => $this->description,
            'seo_description' => $this->seo_description,
        ];
    }

    public function fill($course): void
    {
        $this->title = $course->title ?? '';
        $this->slug = $course->slug ?? '';
        $this->price = $course->price ?? '';
        $this->description = $course->description ?? '';
        $this->seo_description = $course->seo_description ?? '';
        $this->demo_video_storage = $course->demo_video_storage ?? '';
        $this->demo_video_source = $course->demo_video_source ?? '';
        $this->discount = $course->discount ?? '';
    }
}
