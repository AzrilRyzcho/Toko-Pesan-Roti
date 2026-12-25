<?php

namespace App\Http\Requests;

use App\Rules\UniqueSlug;
use Illuminate\Foundation\Http\FormRequest;

class CategoryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check() && auth()->user()->isAdmin();
    }

    public function rules(): array
    {
        $category = $this->route('category');
        $id = $category ? (is_object($category) ? $category->id : $category) : null;
        
        return [
            'name' => ['bail', 'required', 'string', 'max:255', new UniqueSlug('categories', $id)],
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp,gif|max:2048'
        ];
    }
}
