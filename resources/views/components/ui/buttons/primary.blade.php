<button
    {{ $attributes->merge([
        'class' => '
            inline-flex
            items-center
            justify-center
            gap-2
            px-6
            py-3
            rounded-xl
            bg-blue-600
            hover:bg-blue-700
            text-white
            font-semibold
            shadow-sm
            hover:shadow-lg
            transition-all
            duration-200
        '
    ]) }}
>

    {{ $slot }}

</button>