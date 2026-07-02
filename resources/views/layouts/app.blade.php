<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>

    <meta charset="utf-8">

    <meta name="viewport" content="width=device-width, initial-scale=1">

    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Esenay Workspace') }}</title>

    <link rel="preconnect" href="https://fonts.bunny.net">

    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

</head>

<body class="bg-slate-100 antialiased font-sans">

<div class="min-h-screen flex">

    {{-- Sidebar --}}
    @include('layouts.sidebar')

    <div class="flex flex-col flex-1 min-h-screen">

        {{-- Navbar --}}
        @include('layouts.navbar')

        <main class="flex-1 p-8">

            {{ $slot }}

        </main>

        {{-- Footer --}}
        @include('layouts.footer')

    </div>

</div>

</body>

</html>