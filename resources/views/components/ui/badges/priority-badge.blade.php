@props([
'priority'=>'Medium'
])

@php

$classes = match($priority){

'Low'=>'bg-slate-100 text-slate-700',

'Medium'=>'bg-blue-100 text-blue-700',

'High'=>'bg-yellow-100 text-yellow-700',

'Critical'=>'bg-red-100 text-red-700',

default=>'bg-gray-100 text-gray-700'

};

@endphp

<span class="px-3 py-1 rounded-full text-sm font-medium {{ $classes }}">

{{ $priority }}

</span>