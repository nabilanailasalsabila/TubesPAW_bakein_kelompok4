<?php
namespace App\Http\Controllers\Akun;
use App\Http\Controllers\Controller;
use App\Http\Requests\Akun\UpdateProfileRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
class ProfilController extends Controller
{
    public function edit(Request $request): View
    {
        return view('akun.profil', ['user' => $request->user()]);
    }
    public function update(UpdateProfileRequest $request): RedirectResponse
    {
        $data = $request->safe()->only(['name', 'email', 'phone']);
        if ($request->filled('password')) {
            $data['password'] = $request->input('password');
        }
        $request->user()->update($data);
        return back()->with('success', 'Profil berhasil diperbarui.');
    }
}