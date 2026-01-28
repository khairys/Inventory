<?php

namespace App\Http\Requests\MaterialReceived;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Update Received Request
 * Handles validation for updating existing Material Received documents
 */
class UpdateReceivedRequest extends FormRequest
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
            'series_num' => 'required|integer',
            'doc_no' => 'required|string|max:50',
            'trx_date' => 'required|date',
            'dept_id' => 'required|integer',
            'dept_from' => 'nullable|integer',
            'reff_no' => 'nullable|string|max:50',
            'remarks' => 'nullable|string|max:500',
            'doc_status' => 'nullable|integer|in:1,2,3',
            'items' => 'required|array|min:1',
            'items.*.item_code' => 'required|string|max:50',
            'items.*.qty_total' => 'required|numeric|min:0',
            'items.*.qty_pack' => 'nullable|numeric|min:0',
            'items.*.qty_per_pack' => 'nullable|numeric|min:1',
            'items.*.uom_pack' => 'nullable|string|max:20',
            'items.*.uom_content_id' => 'nullable|integer',
            'items.*.currency_id' => 'nullable|integer',
            'items.*.price' => 'nullable|numeric|min:0',
            'items.*.line_uid_po' => 'nullable|string',
            'items.*.doc_no_app' => 'nullable|string|max:50',
            'items.*.line_remark' => 'nullable|string|max:500',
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
            'series_num.required' => 'Document series is required.',
            'doc_no.required' => 'Document number is required.',
            'trx_date.required' => 'Transaction date is required.',
            'trx_date.date' => 'Transaction date must be a valid date.',
            'dept_id.required' => 'Department (To) is required.',
            'items.required' => 'At least one item is required.',
            'items.min' => 'At least one item is required.',
            'items.*.item_code.required' => 'Item code is required for all items.',
            'items.*.qty_total.required' => 'Quantity is required for all items.',
            'items.*.qty_total.min' => 'Quantity must be greater than or equal to 0.',
        ];
    }

    /**
     * Get custom attributes for validator errors.
     *
     * @return array
     */
    public function attributes(): array
    {
        return [
            'series_num' => 'document series',
            'doc_no' => 'document number',
            'trx_date' => 'transaction date',
            'dept_id' => 'department to',
            'dept_from' => 'department from',
            'reff_no' => 'reference number',
            'doc_status' => 'document status',
            'items.*.item_code' => 'item code',
            'items.*.qty_total' => 'quantity',
        ];
    }

    /**
     * Prepare the data for validation.
     */
    protected function prepareForValidation(): void
    {
        $items = $this->input('items', []);
        
        foreach ($items as $index => $item) {
            $items[$index]['uom_content_id'] = $item['uom_content_id'] ?? 1;
            $items[$index]['currency_id'] = $item['currency_id'] ?? 1;
            $items[$index]['qty_pack'] = $item['qty_pack'] ?? 0;
            $items[$index]['qty_per_pack'] = $item['qty_per_pack'] ?? 1;
            $items[$index]['price'] = $item['price'] ?? 0;
        }
        
        $this->merge(['items' => $items]);
    }

    /**
     * Get validated data as array ready for service
     *
     * @return array
     */
    public function toServiceData(): array
    {
        return $this->validated();
    }
}
