<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreStockMovementRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $type = (string) $this->input('type');

        return [
            'idempotency_key' => ['nullable', 'string', 'max:100'],

            'item_id' => ['required', 'integer', Rule::exists('items', 'id')],

            'type' => ['required', 'string', Rule::in(['in', 'out', 'adjustment'])],

            'quantity' => [
                Rule::requiredIf(fn (): bool => in_array($type, ['in', 'out'], true) && ! $this->filled('target_stock')),
                'nullable',
                'integer',
                $type === 'adjustment' ? Rule::notIn([0]) : 'min:1',
            ],
            
            'target_stock' => [
                'nullable',
                'integer',
                'min:0',
            ],

            'note' => ['nullable', 'string', 'max:500'],
        ];
    }
}
