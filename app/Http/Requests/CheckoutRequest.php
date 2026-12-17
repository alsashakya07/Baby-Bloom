<?php
namespace App\Http\Requests;
use Illuminate\Foundation\Http\FormRequest;
class CheckoutRequest extends FormRequest {
    public function authorize(): bool { return $this->user() !== null; }
    public function rules(): array { return [
        'address_id'=>'nullable|exists:addresses,id','zone'=>'required|in:inside_valley,outside_valley',
        'payment_method'=>'required|in:cod,esewa,khalti','coupon_code'=>'nullable|string|exists:coupons,code','notes'=>'nullable|string|max:500',
        'full_name'=>'required_without:address_id|string|max:255','phone'=>'required_without:address_id|string|max:20',
        'address_line'=>'required_without:address_id|string|max:255','city'=>'required_without:address_id|string|max:100',
    ]; }
    public function messages(): array { return ['phone.required_without' => 'A phone number is required for delivery.']; }
}
