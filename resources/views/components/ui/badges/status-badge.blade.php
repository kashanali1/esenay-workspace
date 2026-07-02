@props([
    'status' => 'Planning'
])

@php
    $classes = match($status) {

        'Planning' => 'bg-gray-100 text-gray-700',

        'Pending' => 'bg-yellow-100 text-yellow-700',

        'Development' => 'bg-blue-100 text-blue-700',

        'Testing' => 'bg-purple-100 text-purple-700',

        'Waiting Client' => 'bg-orange-100 text-orange-700',

        'Completed' => 'bg-green-100 text-green-700',

        default => 'bg-red-100 text-red-700'

    };
@endphp

<span class="px-3 py-1 rounded-full text-sm font-medium {{ $classes }}">

{{ $status }}

</span>