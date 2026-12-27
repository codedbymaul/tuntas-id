<?php

namespace App\Http\Requests;

use App\Models\User;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ProfileUpdateRequest extends FormRequest
{
    protected function prepareForValidation(): void
    {
        $updates = [];

        if (is_string($this->input('email'))) {
            $updates['email'] = mb_strtolower(trim($this->input('email')));
        }

        if ($this->has('whatsapp_number')) {
            $rawWa = $this->input('whatsapp_number');
            if (filled($rawWa)) {
                $cleaned = preg_replace('/\D/', '', (string) $rawWa);
                if (str_starts_with($cleaned, '0')) {
                    $cleaned = '62' . substr($cleaned, 1);
                } elseif (str_starts_with($cleaned, '8')) {
                    $cleaned = '62' . $cleaned;
                }
                $updates['whatsapp_number'] = $cleaned !== '' ? $cleaned : null;
            } else {
                $updates['whatsapp_number'] = null;
            }
        }

        if ($updates !== []) {
            $this->merge($updates);
        }
    }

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
            'whatsapp_number' => ['nullable', 'string', 'regex:/^628[0-9]{7,13}$/'],
            'institution' => ['nullable', 'string', 'max:150'],
            'major' => ['nullable', 'string', 'max:150'],
            'bio' => ['nullable', 'string', 'max:300'],
        ];
    }

    /**
     * Custom validation messages.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'name.required' => 'Nama lengkap wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email ini sudah dipakai akun lain.',
            'whatsapp_number.regex' => 'Nomor WhatsApp harus berupa nomor HP Indonesia yang valid (contoh: 081234567890).',
            'institution.max' => 'Nama sekolah atau kampus maksimal 150 karakter.',
            'major.max' => 'Kelas/jurusan maksimal 150 karakter.',
            'bio.max' => 'Bio atau target belajar maksimal 300 karakter.',
        ];
    }
}