@props(['color' => '#e8a0b4', 'top' => '#f5a524', 'seed' => 0])
{{-- Ilustrasi kue SVG offline, dipakai jika produk belum punya foto. --}}
@php
    $bgs = ['#fff3e3', '#fbe9ee', '#eef4ea', '#f3ece6', '#eaf0f8'];
    $bg = $bgs[$seed % count($bgs)];
@endphp
<svg {{ $attributes->merge(['class' => 'cake-art']) }} viewBox="0 0 400 300" role="img" aria-label="Ilustrasi kue">
    <rect width="400" height="300" fill="{{ $bg }}"/>
    <circle cx="330" cy="60" r="70" fill="#ffffff" opacity=".55"/>
    <ellipse cx="200" cy="250" rx="140" ry="18" fill="#2a1d18" opacity=".08"/>
    <rect x="90" y="232" width="220" height="12" rx="6" fill="#d9cfc7"/>
    <rect x="110" y="150" width="180" height="86" rx="14" fill="{{ $color }}"/>
    <path d="M110 170c15 14 30 14 45 0s30-14 45 0 30 14 45 0 30-14 45 0v-8c0-8-6-12-14-12H124c-8 0-14 4-14 12Z" fill="#fffaf3"/>
    <rect x="140" y="104" width="120" height="52" rx="12" fill="{{ $color }}" opacity=".85"/>
    <path d="M140 120c10 10 20 10 30 0s20-10 30 0 20 10 30 0 20-10 30 0v-6c0-6-4-10-10-10H150c-6 0-10 4-10 10Z" fill="#fffaf3"/>
    <circle cx="165" cy="98" r="9" fill="{{ $top }}"/>
    <circle cx="200" cy="92" r="10" fill="#c0392b"/>
    <circle cx="235" cy="98" r="9" fill="{{ $top }}"/>
    <rect x="198" y="62" width="4" height="22" rx="2" fill="#f3d9a4"/>
    <path d="M200 50c5 5 5 10 0 13-5-3-5-8 0-13Z" fill="#f5a524"/>
</svg>
