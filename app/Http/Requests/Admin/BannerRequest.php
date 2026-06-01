<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class BannerRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $rules = [
            'title' => 'required|string|max:255',
            'link' => 'nullable|url|max:500',
            'active' => 'boolean',
        ];

        if ($this->isMethod('POST')) {
            $rules['image'] = 'required|image|mimes:jpeg,png,webp|max:2048';
        } else {
            $rules['image'] = 'nullable|image|mimes:jpeg,png,webp|max:2048';
        }

        return $rules;
    }

    public function messages(): array
    {
        return [
            'image.required' => 'La imagen del banner es obligatoria.',
            'image.image' => 'El archivo debe ser una imagen.',
            'image.mimes' => 'La imagen debe ser jpeg, png o webp.',
            'image.max' => 'La imagen no debe superar los 2MB.',
            'link.url' => 'El link debe ser una URL válida.',
        ];
    }
}
