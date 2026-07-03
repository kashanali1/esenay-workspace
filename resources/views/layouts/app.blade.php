<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>

    <meta charset="utf-8">

    <meta name="viewport" content="width=device-width, initial-scale=1">

    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Esenay Workspace') }}</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

</head>

<body class="bg-slate-100 font-sans antialiased">

<div class="flex min-h-screen">

    @include('layouts.partials.sidebar')

    <div class="flex flex-col flex-1">

        @include('layouts.partials.topbar')

        <main class="flex-1 p-8 overflow-y-auto">

            {{ $slot }}

        </main>

    </div>

</div>

</body>

</html>