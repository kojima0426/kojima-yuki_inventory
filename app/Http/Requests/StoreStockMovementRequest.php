<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreStockMovementRequest extends FormRequest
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
            'type' => 'required|in:in,out',
            'quantity' => 'required|integer|min:1|max:9999',
            'note' => 'nullable|max:255|string',
        ];

    }

    public function attributes(): array
    {
        return [
            'type' => '区分',
            'quantity' => '数量',
            'note' => 'メモ',
        ];
    }

    public function messages(): array
    {
        return [
            'type.required' => '入出庫の選択は必須です。',
            'type.in' => '入出庫は「入庫」または「出庫」のいずれかです。',
            'quantity.required' => '数量は必須です。',
            'quantity.integer' => '数量は整数です。',
            'quantity.min' => '数量は1以上です。',
            'note.max' => 'メモは255文字以内です。',
            'note.string' => 'メモは文字列です。',
        ];
    }
}
