<?php
namespace App\Http\Requests\Akun;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Password;
class RegisterRequest extends FormRequest
{
public function authorize(): bool
{
return true;
}
public function rules(): array
{ return [
            // Nama lengkap tidak boleh berupa alamat email, hanya huruf dan tanda baca nama.
            'name' => ['required', 'string', 'min:3', 'max:100', 'not_regex:/@/', 
"regex:/^[\\pL\\s.'-]+$/u"],
            'email' => ['required', 'string', 'email', 'max:120', 'unique:users,email'],
            'phone' => ['required', 'string', 'regex:/^(\+62|62|0)8[0-9]{7,12}$/'],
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
            'name' => trim((string) $this->name),
            'email' => strtolower(trim((string) $this->email)),
            'phone' => preg_replace('/[\s-]/', '', (string) $this->phone),
        ]);
    }
}