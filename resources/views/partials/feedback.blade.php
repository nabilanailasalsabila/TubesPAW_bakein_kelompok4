{{-- Wadah toast dan modal konfirmasi kustom (pengganti alert/confirm bawaan browser). --}}
<div class="toast-stack" id="toast-stack" aria-live="polite"></div>

@php
    $toasts = [];
    if (session('success')) { $toasts[] = ['type' => 'success', 'message' => session('success')]; }
    if (session('error')) { $toasts[] = ['type' => 'error', 'message' => session('error')]; }
    if (session('info')) { $toasts[] = ['type' => 'info', 'message' => session('info')]; }
    if ($errors->any() && ! session('error')) { $toasts[] = ['type' => 'error', 'message' => 'Periksa kembali isian yang ditandai merah.']; }
@endphp
<script type="application/json" id="flash-data">@json($toasts)</script>

<div class="modal-backdrop" id="confirm-modal" role="dialog" aria-modal="true" aria-labelledby="confirm-title">
    <div class="modal">
        <div class="modal-icon" id="confirm-icon"><x-icon name="alert" class="icon-lg"/></div>
        <h3 id="confirm-title">Yakin?</h3>
        <p id="confirm-text">Tindakan ini tidak bisa dibatalkan.</p>
        <div class="modal-actions">
            <button type="button" class="btn btn-outline" data-modal-cancel>Batal</button>
            <button type="button" class="btn btn-danger" id="confirm-ok">Ya, lanjutkan</button>
        </div>
    </div>
</div>
