<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class CouponRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $couponId = $this->route('coupon')?->id;

        return [
            'code' => 'required|string|max:50|unique:coupons,code,' . $couponId,
            'type' => 'required|in:porcentaje,monto_fijo',
            'value' => 'required|numeric|min:0.01|max:999999.99',
            'active' => 'boolean',
        ];
    }

    public function attributes(): array
    {
        return [
            'code' => 'código',
            'type' => 'tipo',
            'value' => 'valor',
        ];
    }
}
