<?php
namespace App\Http\Requests\Akun;
use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
class UpdateUserRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->role === 'admin';
    }
    public function rules(): array
    {
        $user = $this->route('pengguna');
        return [
            'name' => ['required', 'string', 'min:3', 'max:100', 'not_regex:/@/', "regex:/^[\\pL\\s.'-]+$/u"],
            'email' => ['required', 'string', 'email', 'max:120', Rule::unique('users', 'email')->ignore($user)],
            'phone' => ['nullable', 'string', 'regex:/^(\+62|62|0)8[0-9]{7,12}$/'],
            'role' => ['required', Rule::in(array_keys(User::ROLES))],
            'is_active' => ['boolean'],
            'password' => ['nullable', 'confirmed', Password::min(8)->letters()->numbers()],
        ];
    }
    public function messages(): array
    {
        return (new StoreUserRequest)->messages();
    }
    protected function prepareForValidation(): void
    {
        $this->merge([
            'email' => strtolower(trim((string) $this->email)),
            'phone' => $this->phone ? preg_replace('/[\s-]/', '', (string) $this->phone) : null,
            'is_active' => $this->boolean('is_active'),
        ]);
    }
    public function withValidator($validator): void
    {
        $validator->after(function ($validator) {
            $target = $this->route('pengguna');
            if ($target && $target->id === $this->user()->id) {
                if ($this->input('role') !== 'admin') {
                    $validator->errors()->add('role', 'Anda tidak bisa menurunkan peran akun Anda sendiri.');
                }
                if (! $this->boolean('is_active')) {$validator->errors()->add('is_active', 'Anda tidak bisa menonaktifkan akun Anda sendiri.');
                }
            }
        });
    }
}