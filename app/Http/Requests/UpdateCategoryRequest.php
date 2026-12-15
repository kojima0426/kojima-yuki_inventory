<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateCategoryRequest extends FormRequest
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
            'name' => [
                        'required',
                        'string',
                        'max:50',
                        Rule::unique('categories', 'name')->ignore($this->route('category')),
                        ] ,
        ];
    }

     public function attributes(): array
    {
        return [
            'name' => 'カテゴリ名',
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'カテゴリ名は必須です。',
            'name.string' => 'カテゴリ名は文字列です。',
            'name.max' => 'カテゴリ名は50文字以内です。',
            'name.unique' => 'このカテゴリ名は既に使用されています。',
        ];
    }
}
