<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateItemRequest extends FormRequest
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
            'category_id' => 'required|integer|exists:categories,id',
            'supplier_id' => 'required|integer|exists:suppliers,id',
            'price' => 'required|integer|min:0|max:1000000',
            'reorder_point' => 'required|integer|min:0|max:9999',
            'description' => 'string|max:1000|nullable',
            'image_path' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'remove_image' => 'sometimes|boolean',
        ];

    }

    public function attributes(): array
    {
        return [
            'name' => '商品名',
            'category_id' => 'カテゴリ',
            'supplier_id' => '仕入先',
            'price' => '単価',
            'reorder_point' => '発注点',
            'description' => '説明',
            'image_path' => '商品画像',
            'remove_image' => '商品画像の削除',
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => '商品名は必須です。',
            'name.string' => '商品名は文字列です。',
            'name.max' => '商品名は100文字以内です。',
            'category_id.required' => 'カテゴリは必須です。',
            'category_id.integer' => 'カテゴリIDは整数です。',
            'category_id.exists' => '選択されたカテゴリは存在しません。',
            'supplier_id.required' => '仕入先は必須です。',
            'supplier_id.integer' => '仕入先は整数です。',
            'supplier_id.exists' => '選択された仕入先は存在しません。',
            'price.required' => '価格は必須です。',
            'price.integer' => '価格は整数です。',
            'price.min' => '価格は0円以上です。',
            'price.max' => '価格は1,000,000円以下です。',
            'reorder_point.required' => '発注点は必須です。',
            'reorder_point.integer' => '発注点は整数です。',
            'reorder_point.min' => '発注点は0個以上です。',
            'reorder_point.max' => '発注点は9,999個以下です。',
            'description.string' => '説明文は文字列です。',
            'description.max' => '説明文は1,000文字以内です。',
            'image_path.image' => '画像ファイルを選択してください。',
            'image_path.mimes' => '画像ファイルの形式はjpeg、png、jpgのいずれかです。',
            'image_path.max' => '画像ファイルのサイズは2MB以下です。',
            'remove_image.boolean' => '画像削除の指定が正しくありません。',
        ];
    }
}
