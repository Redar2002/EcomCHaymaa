<?php

namespace App\Http\Requests;

use App\Enums\PaymentMethod;
use App\Rules\MoroccanPhone;
use App\Services\Payment\PaymentManager;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CheckoutRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $city = $this->input('city') === '__other' ? $this->input('city_other') : $this->input('city');

        $this->merge([
            'city' => is_string($city) ? trim($city) : $city,
            'payment_method' => $this->input('payment_method', PaymentMethod::CashOnDelivery->value),
        ]);
    }

    public function rules(): array
    {
        $methods = array_map(fn (PaymentMethod $m) => $m->value, app(PaymentManager::class)->availableMethods());

        return [
            'customer_name' => ['required', 'string', 'min:3', 'max:120'],
            'phone' => ['required', 'string', 'max:25', new MoroccanPhone],
            'email' => ['required', 'string', 'email', 'max:190'],
            'city' => ['required', 'string', 'min:2', 'max:100'],
            'address' => ['required', 'string', 'min:8', 'max:500'],
            'notes' => ['nullable', 'string', 'max:1000'],
            'payment_method' => ['required', Rule::in($methods)],
        ];
    }

    public function attributes(): array
    {
        return [
            'customer_name' => 'nom complet',
            'phone' => 'téléphone',
            'email' => 'e-mail',
            'city' => 'ville',
            'address' => 'adresse',
            'notes' => 'note',
            'payment_method' => 'mode de paiement',
        ];
    }

    /** @return array{customer_name:string, phone:string, email:string, city:string, address:string, notes:?string} */
    public function customer(): array
    {
        return $this->safe()->only(['customer_name', 'phone', 'email', 'city', 'address', 'notes']);
    }

    public function paymentMethod(): PaymentMethod
    {
        return PaymentMethod::from($this->validated('payment_method'));
    }
}
