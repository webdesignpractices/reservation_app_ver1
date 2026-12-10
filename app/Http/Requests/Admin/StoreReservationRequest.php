<?php

namespace App\Http\Requests\Admin;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreReservationRequest extends FormRequest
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
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'customer_type' => ['required', 'in:member,guest'],
            'user_id'       => ['required_if:customer_type,member','nullable' ,'exists:users,id'], // 会員ID（ゲストの場合はダミーIDやnull）
            'guest_name' => ['required_if:customer_type,guest', 'nullable', 'string','max:255'],
            'guest_tel' =>['required_if:customer_type,guest', 'nullable', 'string', 'max:30'],
            'staff_id'      => ['required', 'exists:staff,id'],
            'service_ids'   => ['required', 'array'],
            'service_ids.*' => ['exists:services,id'],
            'start_at'      => ['required', 'date'],
            'memo'          => ['nullable', 'string'],
        ];
    }
}
