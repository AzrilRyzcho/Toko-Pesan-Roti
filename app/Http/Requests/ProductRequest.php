<?php

namespace App\Http\Requests;

use App\Rules\UniqueSlug;
use Illuminate\Foundation\Http\FormRequest;

class ProductRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check() && auth()->user()->isAdmin();
    }

    public function rules(): array
    {
        $product = $this->route('product');
        $id = $product ? (is_object($product) ? $product->id : $product) : null;
        
        return [
            'category_id' => 'required|exists:categories,id',
            'name' => ['bail', 'required', 'string', 'max:255', new UniqueSlug('products', $id)],
            'description' => 'nullable|string',
            'allergens' => 'nullable|string|max:255',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp,gif|max:2048',
            'is_available' => 'nullable|boolean'
        ];
    }
}
