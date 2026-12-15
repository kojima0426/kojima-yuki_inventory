<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateSupplierRequest extends FormRequest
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
            'name' => 'required|string|max:100',
            'phone' => 'nullable|max:20|string|regex:/\A[0-9-]+\z/',
            'email' => 'nullable|email',
            'address' => 'nullable|max:255|string',
        ];
    }

    public function attributes(): array
    {
        return [
            'name' => '仕入先名',
            'phone' => '電話番号',
            'email' => 'メールアドレス',
            'address' => '住所',
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => '仕入先名は必須です。',
            'name.string' => '仕入先名は文字列です。',
            'name.max' => '仕入先名は100文字以内です。',
            'phone.max' => '電話番号は20文字以内です。',
            'phone.string' => '電話番号は文字列です。',
            'phone.regex' => '電話番号は数字とハイフンのみで入力してください。',
            'email.email' => 'メールアドレスの形式が正しくありません。',
            'address.max' => '住所は255文字以内です。',
            'address.string' => '住所は文字列です。',
        ];
    }
}
