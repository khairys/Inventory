<?php

namespace App\Http\Requests\MaterialReceived;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Update Detail Request
 * Handles validation for inline detail updates
 */
class UpdateDetailRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return can_perform_action(83, 'EDIT');
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'trx_uid' => 'required|string',
            'changes' => 'required|array|min:1',
            'changes.*.LINE_UID' => 'required|string',
            'changes.*.TRX_Date' => 'nullable|date',
            'changes.*.Brand' => 'nullable|string|max:100',
            'changes.*.QtyTotal' => 'nullable|numeric|min:0',
            'changes.*.Unit' => 'nullable|string|max:20',
            'changes.*.LineRemarks' => 'nullable|string|max:500',
            'changes.*.RefNumber' => 'nullable|string|max:50',
        ];
    }

    /**
     * Get custom messages for validator errors.
     *
     * @return array
     */
    public function messages(): array
    {
        return [
            'trx_uid.required' => 'Transaction UID is required.',
            'changes.required' => 'At least one change is required.',
            'changes.min' => 'At least one change is required.',
            'changes.*.LINE_UID.required' => 'Line UID is required for all changes.',
        ];
    }
}
