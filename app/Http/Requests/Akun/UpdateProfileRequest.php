<?php
namespace App\Http\Requests\Akun;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
class UpdateProfileRequest extends FormRequest
{
public function authorize(): bool
{
return $this->user() !== null;
}
public function rules(): array
{
return [
'name' => ['required', 'string', 'min:3', 'max:100', 'not_regex:/@/', 
"regex:/^[\\pL\\s.'-]+$/u"],
'email' => ['required', 'string', 'email', 'max:120', Rule::unique('users', 
'email')->ignore($this->user())],'phone' => ['required', 'string', 'regex:/^(\+62|62|0)8[0-9]{7,12}$/'],
            'current_password' => ['nullable', 'required_with:password', 'current_password'],
            'password' => ['nullable', 'confirmed', Password::min(8)->letters()->numbers()],
        ];
    }
    public function messages(): array
    {
        return (new StoreUserRequest)->messages() + [
            'current_password.required_with' => 'Isi kata sandi saat ini untuk mengganti kata sandi.',
        ];
    }
    protected function prepareForValidation(): void
    {
        $this->merge([
            'email' => strtolower(trim((string) $this->email)),
            'phone' => preg_replace('/[\s-]/', '', (string) $this->phone),
        ]);
    }
}