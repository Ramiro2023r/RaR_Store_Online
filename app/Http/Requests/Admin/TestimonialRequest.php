<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class TestimonialRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'comment' => 'required|string',
            'rating' => 'required|integer|min:1|max:5',
            'active' => 'boolean',
        ];
    }

    public function attributes(): array
    {
        return [
            'name' => 'nombre',
            'comment' => 'comentario',
            'rating' => 'calificación',
        ];
    }
}
