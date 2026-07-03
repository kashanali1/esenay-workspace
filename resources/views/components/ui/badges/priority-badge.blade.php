@props(['priority'])

@php
$colors = [
    'Low' => 'bg-green-100 text-green-700',
    'Medium' => 'bg-yellow-100 text-yellow-700',
    'High' => 'bg-red-100 text-red-700',
];

$class = $colors[$priority] ?? 'bg-gray-100 text-gray-700';
@endphp

<span class="px-3 py-1 rounded-full text-xs font-semibold {{ $class }}">
    {{ $priority }}
</span>