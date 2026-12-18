{{-- Form tambah/ubah pengguna. Pemilik: Abiyyu Wahyu Adji --}}
<div class="card-body form">
    <div class="field @error('name') has-error @enderror">
        <label class="label" for="name">Nama lengkap</label>
        <input class="input" id="name" name="name" value="{{ old('name', $user->name) }}" autocomplete="off" required data-person-name placeholder="Contoh: Rina Kartika">
        <p class="error {{ $errors->has('name') ? '' : 'hidden' }}" data-error-for="name">{{ $errors->first('name') }}</p>
    </div>
    <div class="grid-2">
        <div class="field @error('email') has-error @enderror">
            <label class="label" for="email">Email</label>
            <input class="input" type="email" id="email" name="email" value="{{ old('email', $user->email) }}" autocomplete="off" required placeholder="nama@bakein.id">
            @error('email')<p class="error">{{ $message }}</p>@enderror
        </div>
        <div class="field @error('phone') has-error @enderror">
            <label class="label" for="phone">Nomor WhatsApp <span class="opt">(opsional)</span></label>
            <input class="input" type="tel" id="phone" name="phone" value="{{ old('phone', $user->phone) }}" autocomplete="off" placeholder="081234567890">
            @error('phone')<p class="error">{{ $message }}</p>@enderror
        </div>
    </div>
    <div class="grid-2">
        <div class="field @error('role') has-error @enderror">
            <label class="label" for="role">Peran</label>
            <select class="select" id="role" name="role" required>
                @foreach (\App\Models\User::ROLES as $value => $label)
                    <option value="{{ $value }}" @selected(old('role', $user->role) === $value)>{{ $label }}</option>
                @endforeach
            </select>
            @error('role')<p class="error">{{ $message }}</p>@else<p class="help">Kasir bisa melayani POS, approval, produksi, dan laporan.</p>@enderror
        </div>
        <div class="field @error('is_active') has-error @enderror">
            <span class="label">Status akun</span>
            <input type="hidden" name="is_active" value="0">
            <label class="check" style="min-height:46px"><input type="checkbox" name="is_active" value="1" @checked(old('is_active', $user->is_active))> Akun aktif dan boleh masuk</label>
            @error('is_active')<p class="error">{{ $message }}</p>@enderror
        </div>
    </div>
    <div class="grid-2">
        <div class="field @error('password') has-error @enderror">
            <label class="label" for="password">Kata sandi @if ($user->exists)<span class="opt">(kosongkan jika tidak diganti)</span>@endif</label>
            @include('partials.password-input', ['id' => 'password', 'name' => 'password', 'autocomplete' => 'new-password', 'required' => ! $user->exists, 'placeholder' => 'Minimal 8 karakter'])
            @error('password')<p class="error">{{ $message }}</p>@enderror
        </div>
        <div class="field">
            <label class="label" for="password_confirmation">Ulangi kata sandi</label>
            @include('partials.password-input', ['id' => 'password_confirmation', 'name' => 'password_confirmation', 'autocomplete' => 'new-password', 'required' => ! $user->exists])
        </div>
    </div>
</div>