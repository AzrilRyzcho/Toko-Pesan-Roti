<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <link rel="icon" href="{{ asset('favicon.ico') }}?v=roti">
    <title>{{ \App\Services\SettingService::get('store_name') }}</title>

    <!-- Scripts & Styles -->
    <x-theme-init />
    @vite(['resources/sass/app.scss', 'resources/js/app.js'])
</head>
<body class="bg-bakery-cream">
    <x-theme-toggle class="position-absolute top-0 end-0 m-3 z-3" />
    {{ $slot }}
</body>
</html>
