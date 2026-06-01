<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class UpdateOrderStatusRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'status' => 'required|in:pendiente,confirmado,preparando,enviado,entregado,cancelado',
        ];
    }

    public function attributes(): array
    {
        return [
            'status' => 'estado',
        ];
    }
}
