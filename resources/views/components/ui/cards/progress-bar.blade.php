@props([
'progress'=>0
])

<div>

<div class="flex justify-between mb-2">

<span class="text-sm text-gray-500">

Progress

</span>

<span class="font-semibold">

{{ $progress }}%

</span>

</div>

<div class="w-full bg-slate-200 rounded-full h-3">

<div
class="bg-blue-600 h-3 rounded-full transition-all duration-500"
style="width:{{ $progress }}%">

</div>

</div>

</div>