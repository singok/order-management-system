<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;

class OrderRequest extends FormRequest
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
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'order_items' => 'required|array',
            'order_items.*.product_name' => 'required|string|distinct|max:255',
            'order_items.*.quantity' => 'required|integer|min:1',
            'order_items.*.price' => 'required|numeric|min:1'
        ];
    }

    public function messages(): array
    {
        return [
            'order_items.required' => 'Order Items are required.',
            'order_items.*.product_name.required' => 'Product name is required.',
            'order_items.*.product_name.distinct' => 'Product name must be distinct.',
            'order_items.*.product_name.max' => 'Product name cannot be longer than 255 characters.',
            'order_items.*.quantity.required' => 'Quantity is required.',
            'order_items.*.quantity.integer' => 'Quantity must be number.',
            'order_items.*.quantity.min' => 'Quantity must be at least 1.',
            'order_items.*.price.required' => 'Price is required.',
            'order_items.*.price.numeric' => 'Price must be number.',
            'order_items.*.price.min' => 'Price must be at least 1.'
        ];
    }

    protected function failedValidation(Validator $validator)
    {
        throw new HttpResponseException(
            response()->json([
                'success' => false,
                'message' => $validator->errors()->first()
            ], 422)
        );
    }
}
