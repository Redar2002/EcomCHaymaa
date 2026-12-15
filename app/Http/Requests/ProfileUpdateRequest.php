<?php

namespace App\Http\Requests;

use App\Models\User;
use App\Rules\MoroccanPhone;
use App\Support\Phone;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ProfileUpdateRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'string',
                'lowercase',
                'email',
                'max:255',
                Rule::unique(User::class)->ignore($this->user()->id),
            ],
            'phone' => ['nullable', 'string', 'max:25', new MoroccanPhone],
        ];
    }

    public function attributes(): array
    {
        return ['name' => 'nom', 'email' => 'e-mail', 'phone' => 'téléphone'];
    }

    public function validated($key = null, $default = null)
    {
        $data = parent::validated($key, $default);
        if ($key === null && filled($data['phone'] ?? null)) {
            $data['phone'] = Phone::normalize($data['phone']);
        }

        return $data;
    }
}
