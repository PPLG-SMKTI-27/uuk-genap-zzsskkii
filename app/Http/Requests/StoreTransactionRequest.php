<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreTransactionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        return [
            'date' => ['required', 'date'],
            'customer_name' => ['nullable', 'string', 'max:255'],
            'status' => ['required', 'in:sudah,belum'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.product_id' => ['required', 'distinct', 'exists:products,id'],
            'items.*.quantity' => ['required', 'numeric', 'gt:0'],
        ];
    }

    protected function prepareForValidation(): void
    {
        $items = array_values(array_filter($this->input('items', []), function ($item) {
            return filled($item['product_id'] ?? null) && filled($item['quantity'] ?? null);
        }));

        $this->merge([
            'items' => $items,
        ]);
    }
}
