<?php

namespace App\Http\Requests\Web;

use Illuminate\Foundation\Http\FormRequest;

class CheckoutRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'customer_name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'email' => 'nullable|email|max:255',
            'address' => 'required|string|max:500',
            'notes' => 'nullable|string|max:1000',
            'delivery_type' => 'required|in:delivery,pickup',
        ];
    }

    public function attributes(): array
    {
        return [
            'customer_name' => 'nombre',
            'phone' => 'teléfono',
            'email' => 'correo electrónico',
            'address' => 'dirección',
            'delivery_type' => 'tipo de entrega',
        ];
    }
}
