<?php

if (! function_exists('rupiah')) {
    function rupiah(int|float|null $amount): string
    {
        return 'Rp '.number_format((float) $amount, 0, ',', '.');
    }
}

if (! function_exists('tanggal')) {
    function tanggal($date, string $format = 'j M Y, H:i'): string
    {
        if (! $date) {
            return '-';
        }

        return \Illuminate\Support\Carbon::parse($date)->locale('id')->translatedFormat($format);
    }
}

if (! function_exists('safe_route')) {
    /**
     * URL route milik modul lain. Mengembalikan '#' bila modul tersebut belum
     * digabung, sehingga setiap modul tetap bisa berjalan sendiri di branch fitur.
     */
    function safe_route(string $name, mixed $parameters = []): string
    {
        return \Illuminate\Support\Facades\Route::has($name) ? route($name, $parameters) : '#';
    }
}
