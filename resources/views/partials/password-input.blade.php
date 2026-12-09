{{-- Input kata sandi dengan tombol lihat/sembunyikan. --}}
<div class="password-field">
    <input class="input" type="password" id="{{ $id }}" name="{{ $name }}" autocomplete="{{ $autocomplete }}" {{ ($required ?? true) ? 'required' : '' }} minlength="{{ $minlength ?? 0 }}" placeholder="{{ $placeholder ?? '' }}">
    <button type="button" class="password-toggle" data-toggle-password="{{ $id }}" aria-label="Tampilkan kata sandi"><x-icon name="eye"/></button>
</div>
