<?php
namespace App\Http\Controllers\Akun;
use App\Http\Controllers\Controller;
use App\Http\Requests\Akun\StoreUserRequest;
use App\Http\Requests\Akun\UpdateUserRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
/**
 * CRUD Pengguna (khusus admin). Pemilik: Abiyyu Wahyu Adji
 */
class PenggunaController extends Controller
{
    public function index(Request $request): View
    {
        $users = User::query()
            ->withCount('orders')
            ->when($request->filled('q'), function ($q) use ($request) {
                $term = '%'.$request->input('q').'%';
                $q->where(fn ($w) => $w->where('name', 'like', $term)->orWhere('email', 'like', $term));
            })
            ->when($request->filled('role'), fn ($q) => $q->where('role', $request->input('role')))
            ->orderByRaw("CASE role WHEN 'admin' THEN 1 WHEN 'kasir' THEN 2 ELSE 3 END")
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();
        $counts = User::selectRaw('role, count(*) as total')->groupBy('role')->pluck('total', 'role');
        return view('akun.pengguna.index', compact('users', 'counts'));
    }
    public function create(): View
    {
        return view('akun.pengguna.create', ['user' => new User(['role' => 'kasir', 'is_active' => true])]);
    }
    public function store(StoreUserRequest $request): RedirectResponse
    {
        User::create($request->validated());
        return redirect()->route('pengguna.index')->with('success', 'Pengguna baru berhasil ditambahkan.');
    }
    public function show(User $pengguna): RedirectResponse
    {
        return redirect()->route('pengguna.edit', $pengguna);
    }
    public function edit(User $pengguna): View
    {
        return view('akun.pengguna.edit', ['user' => $pengguna]);
    }
    public function update(UpdateUserRequest $request, User $pengguna): RedirectResponse
    {
        $data = $request->safe()->except(['password', 'password_confirmation']);
        if ($request->filled('password')) {
            $data['password'] = $request->input('password');
        }
        $pengguna->update($data);
        return redirect()->route('pengguna.index')->with('success', 'Data pengguna berhasil diperbarui.');
    }
    public function destroy(Request $request, User $pengguna): RedirectResponse
    {
        if ($pengguna->id === $request->user()->id) {
            return back()->with('error', 'Anda tidak bisa menghapus akun Anda sendiri.');
        }
        $pengguna->tokens()->delete();
        $pengguna->delete();
        return redirect()->route('pengguna.index')->with('success', 'Pengguna berhasil dihapus.');
    }
}