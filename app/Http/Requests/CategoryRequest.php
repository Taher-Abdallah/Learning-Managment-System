<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CategoryRequest extends FormRequest
{

    protected $errorBag = 'updateBag';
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
            'name' => ['required', 'string', 'max:255'],
            'image' => ['nullable'],
            'icon' => ['nullable'],
            'is_active' => ['required', 'boolean'],
            'show_at_trending' => ['required', 'boolean'],
            'parent_id' => ['nullable', 'exists:categories,id'],
        ];
    }
}
