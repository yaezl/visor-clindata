<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'ClinData') }}</title>
    <link rel="shortcut icon" href="{{ asset('assets/images/logo.png') }}" type="image/x-icon">

    @vite([
        'resources/sass/app.scss',
        'resources/js/app.js',
    ])
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link
    rel="stylesheet"
    href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@24,400,0,0">
</head>

<body>

<div class="app-layout" data-app-shell>

    <x-layout.sidebar />

    {{-- Fondo oscuro que cierra el menú en mobile --}}
    <div class="sidebar-backdrop" data-sidebar-backdrop aria-hidden="true"></div>

    <div class="app-content">

        <x-layout.topbar />

        <main class="page-content">

            {{ $slot }}

        </main>

    </div>

</div>

</body>
</html>
