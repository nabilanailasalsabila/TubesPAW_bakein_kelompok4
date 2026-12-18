<?php
namespace App\Http\Controllers\Akun;
use App\Http\Controllers\Controller;
use App\Http\Requests\Akun\LoginRequest;
use App\Http\Requests\Akun\RegisterRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
class AuthController extends Controller
{
public function showLogin(): View
{
return view('akun.masuk');
}
public function login(LoginRequest $request): RedirectResponse
{$key = Str::lower($request->input('email')).'|'.$request->ip();
        if (RateLimiter::tooManyAttempts($key, 5)) {
            throw ValidationException::withMessages([
                'email' => __('auth.throttle', ['seconds' => RateLimiter::availableIn($key)]),
            ]);
        }
        if (! Auth::attempt($request->only('email', 'password'), $request
>boolean('remember'))) {
            RateLimiter::hit($key);
            throw ValidationException::withMessages(['email' => __('auth.failed')]);
        }
        if (! Auth::user()->is_active) {
            Auth::logout();
            throw ValidationException::withMessages(['email' => 'Akun Anda sedang 
dinonaktifkan. Hubungi admin Bake In.']);
        }
        RateLimiter::clear($key);
        $request->session()->regenerate();
        $user = Auth::user();
        if ($user->isInternal()) {
            return redirect()->intended(route('dashboard'))->with('success', 'Selamat datang 
kembali, '.$user->name.'.');
        }
        return redirect()->intended(url('/'))->with('success', 'Halo '.$user->name.', selamat 
datang kembali.');
    }
    public function showRegister(): View
    {
        return view('akun.daftar');
    }
    public function register(RegisterRequest $request): RedirectResponse
    {
        $user = User::create($request->validated() + ['role' => 'pelanggan', 'is_active' => 
true]);
        Auth::login($user);
        $request->session()->regenerate();
        return redirect()->intended(url('/'))->with('success', 'Akun berhasil dibuat. Sekarang 
Anda bisa memesan custom cake.');
    }
    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/')->with('info', 'Anda sudah keluar dari akun.');
    }
}