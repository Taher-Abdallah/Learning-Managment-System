<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class HeroRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'label'               => 'nullable|string|max:255',
            'title'               => 'nullable|string|max:255',
            'subtitle'            => 'nullable|string|max:255',
            'button_text'         => 'nullable|string|max:255',
            'button_url'          => 'nullable|url',
            'video_button_text'   => 'nullable|string|max:255',
            'video_button_url'    => 'nullable|url',
            'banner_item_title'   => 'nullable|string|max:255',
            'banner_item_subtitle' => 'nullable|string|max:255',
            'round_text'          => 'nullable|string|max:255',
            'image'               => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
        ];
    }
}
