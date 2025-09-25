@props([
    'variant' => 'default',
    'size' => 'md',
])

@php
$baseClasses = 'inline-flex items-center font-semibold border';

$variants = [
    'default' => 'bg-gov-blue-100 text-gov-blue-800 border-gov-blue-200',
    'success' => 'bg-green-100 text-green-800 border-green-200',
    'warning' => 'bg-yellow-100 text-yellow-800 border-yellow-200',
    'danger' => 'bg-red-100 text-red-800 border-red-200',
    'info' => 'bg-blue-100 text-blue-800 border-blue-200',
    'secondary' => 'bg-gray-100 text-gray-800 border-gray-200',
    'gold' => 'bg-gov-gold-100 text-gov-gold-800 border-gov-gold-200',
    'aktif' => 'bg-green-100 text-green-800 border-green-200',
    'diproses' => 'bg-yellow-100 text-yellow-800 border-yellow-200',
    'diterima' => 'bg-green-100 text-green-800 border-green-200',
    'ditolak' => 'bg-red-100 text-red-800 border-red-200',
    'nonaktif' => 'bg-gray-100 text-gray-800 border-gray-200',
];

$sizes = [
    'sm' => 'px-2 py-0.5 text-xs rounded-full',
    'md' => 'px-3 py-1 text-xs rounded-full',
    'lg' => 'px-4 py-1.5 text-sm rounded-full',
];

$classes = $baseClasses . ' ' . ($variants[$variant] ?? $variants['default']) . ' ' . ($sizes[$size] ?? $sizes['md']);
@endphp

<span {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</span>
