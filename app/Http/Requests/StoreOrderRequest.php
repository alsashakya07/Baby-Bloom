<?php
namespace App\Http\Requests;
use Illuminate\Foundation\Http\FormRequest;
class StoreOrderRequest extends FormRequest {
    public function authorize(): bool { return $this->user()?->isAdmin() ?? false; }
    public function rules(): array { return [
        'user_id'=>'required|exists:users,id','address_id'=>'nullable|exists:addresses,id',
        'items'=>'required|array|min:1','items.*.product_id'=>'required|exists:products,id','items.*.quantity'=>'required|integer|min:1',
        'payment_method'=>'required|in:cod,esewa,khalti','status'=>'nullable|in:pending,confirmed,processing,shipped,delivered,cancelled',
    ]; }
}
