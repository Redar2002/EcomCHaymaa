<?php

namespace App\Http\Requests;

use App\Rules\MoroccanPhone;
use Illuminate\Contracts\Encryption\DecryptException;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Validation\Validator;

/**
 * Anti-spam : champ « pot de miel » invisible + délai minimal de remplissage
 * (horodatage chiffré inséré dans le formulaire). Le rate limiting est
 * appliqué sur la route (throttle:contact).
 */
class ContactRequest extends FormRequest
{
    public const MIN_SECONDS = 3;

    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'min:2', 'max:120'],
            'email' => ['required', 'string', 'email', 'max:190'],
            'phone' => ['nullable', 'string', 'max:25', new MoroccanPhone],
            'subject' => ['required', 'string', 'min:3', 'max:150'],
            'message' => ['required', 'string', 'min:10', 'max:5000'],
            'website' => ['nullable', 'max:0'],
            'form_token' => ['required', 'string'],
        ];
    }

    public function after(): array
    {
        return [
            function (Validator $validator) {
                if ($validator->errors()->isNotEmpty()) {
                    return;
                }
                try {
                    $startedAt = (int) Crypt::decryptString((string) $this->input('form_token'));
                } catch (DecryptException) {
                    $validator->errors()->add('message', 'Le formulaire a expiré, veuillez réessayer.');

                    return;
                }
                if (time() - $startedAt < self::MIN_SECONDS) {
                    $validator->errors()->add('message', 'Message envoyé trop rapidement, veuillez réessayer.');
                }
            },
        ];
    }

    public function attributes(): array
    {
        return [
            'name' => 'nom',
            'email' => 'e-mail',
            'phone' => 'téléphone',
            'subject' => 'sujet',
            'message' => 'message',
            'website' => 'site web',
            'form_token' => 'jeton du formulaire',
        ];
    }

    public static function token(): string
    {
        return Crypt::encryptString((string) time());
    }
}
