<?php
namespace App\Http\Requests;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
class StoreProductRequest extends FormRequest {
    public function authorize(): bool { return $this->user()?->isAdmin() ?? false; }
    public function rules(): array { return [
        'category_id'=>'required|exists:categories,id','name'=>'required|string|max:255','description'=>'required|string','short_description'=>'nullable|string|max:500',
        'price'=>'required|numeric|min:0','compare_price'=>'nullable|numeric|gt:price','sku'=>['required','string', Rule::unique('products','sku')->ignore($this->route('product'))],
        'brand'=>'nullable|string|max:100','stock'=>'required|integer|min:0','is_featured'=>'boolean','is_active'=>'boolean','age_group'=>'nullable|string|max:50',
        'images'=>'nullable|array|max:6','images.*'=>'image|max:2048',
        'variants'=>'nullable|array','variants.*.size'=>'nullable|string|max:20','variants.*.color'=>'nullable|string|max:50','variants.*.stock'=>'required_with:variants|integer|min:0','variants.*.price'=>'nullable|numeric|min:0',
    ]; }
}
