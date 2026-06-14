<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreCategoryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $categoryId = $this->route('category')?->id;

        return [
            'name' => 'required|string|min:3|max:100|unique:categories,name' . ($categoryId ? ",$categoryId" : ''),
            'slug' => 'required|string|min:3|max:100|unique:categories,slug' . ($categoryId ? ",$categoryId" : ''),
            'description' => 'nullable|string|max:1000',
            'is_active' => 'boolean',
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Nama kategori harus diisi.',
            'name.unique' => 'Nama kategori sudah ada.',
            'name.min' => 'Nama kategori minimal 3 karakter.',
            'slug.required' => 'Slug harus diisi.',
            'slug.unique' => 'Slug sudah ada.',
        ];
    }
}
