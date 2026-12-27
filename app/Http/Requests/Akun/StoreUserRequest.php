<?php
namespace App\Http\Requests\Akun;
use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
class StoreUserRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->role === 'admin';
    }
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'min:3', 'max:100', 'not_regex:/@/', "regex:/^[\\pL\\s.'-]+$/u"],
            'email' => ['required', 'string', 'email', 'max:120', 'unique:users,email'],
            'phone' => ['nullable', 'string', 'regex:/^(\+62|62|0)8[0-9]{7,12}$/'],
            'role' => ['required', Rule::in(array_keys(User::ROLES))],
            'is_active' => ['boolean'],
            'password' => ['required', 'confirmed', Password::min(8)->letters()->numbers()],
        ];
    }
    public function messages(): array
    {
        return [
            'name.not_regex' => 'Nama lengkap tidak boleh diisi alamat email.',
            'name.regex' => 'Nama lengkap hanya boleh berisi huruf dan spasi.',
            'phone.regex' => 'Nomor WhatsApp harus diawali 08 atau +62, contoh 081234567890.',
        ];
    }
    protected function prepareForValidation(): void
    {
        $this->merge([
            'email' => strtolower(trim((string) $this->email)),
            'phone' => $this->phone ? preg_replace('/[\s-]/', '', (string) $this->phone) : null,
            'is_active' => $this->boolean('is_active'),
        ]);
    }
}