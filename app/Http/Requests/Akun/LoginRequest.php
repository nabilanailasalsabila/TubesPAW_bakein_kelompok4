<?php
namespace App\Http\Requests\Akun;
use Illuminate\Foundation\Http\FormRequest;
class LoginRequest extends FormRequest
{
public function authorize(): bool
{
return true;
}
public function rules(): array
{
return [
'email' => ['required', 'string', 'email'],
'password' => ['required', 'string'],
];
}
protected function prepareForValidation(): void
{
$this->merge(['email' => strtolower(trim((string) $this->email))]);
}
}