<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class ProductRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $rules = [
            'category_id' => 'required|exists:categories,id',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'offer_price' => 'nullable|numeric|min:0|lt:price',
            'stock' => 'required|integer|min:0',
            'featured' => 'boolean',
            'status' => 'boolean',
        ];

        if ($this->isMethod('POST')) {
            $rules['images'] = 'nullable|array|max:5';
            $rules['images.*'] = 'image|mimes:jpeg,png,webp|max:2048';
        }

        return $rules;
    }

    public function messages(): array
    {
        return [
            'offer_price.lt' => 'El precio de oferta debe ser menor al precio regular.',
            'images.max' => 'Máximo 5 imágenes por producto.',
            'images.*.max' => 'Cada imagen no debe superar los 2MB.',
            'images.*.mimes' => 'Las imágenes deben ser jpeg, png o webp.',
        ];
    }
}
