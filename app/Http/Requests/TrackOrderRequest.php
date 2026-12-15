<?php

namespace App\Http\Requests;

use App\Rules\MoroccanPhone;
use Illuminate\Foundation\Http\FormRequest;

class TrackOrderRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->merge(['number' => strtoupper(trim((string) $this->input('number')))]);
    }

    public function rules(): array
    {
        return [
            'number' => ['required', 'string', 'max:30'],
            'phone' => ['required', 'string', 'max:25', new MoroccanPhone],
        ];
    }

    public function attributes(): array
    {
        return ['number' => 'numéro de commande', 'phone' => 'téléphone'];
    }
}
