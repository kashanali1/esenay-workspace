@props(['status'])

@php
$colors = [
    'Planning' => 'bg-slate-100 text-slate-700',
    'Pending' => 'bg-yellow-100 text-yellow-700',
    'Active' => 'bg-blue-100 text-blue-700',
    'Completed' => 'bg-green-100 text-green-700',
    'Cancelled' => 'bg-red-100 text-red-700',
];

$class = $colors[$status] ?? 'bg-gray-100 text-gray-700';
@endphp

<span class="px-3 py-1 rounded-full text-xs font-semibold {{ $class }}">
    {{ $status }}
</span>