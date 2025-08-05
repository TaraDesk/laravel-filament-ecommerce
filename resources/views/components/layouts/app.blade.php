<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-theme="light">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="icon" href="/favicon.ico" />

        <title>{{ $title ?? 'Page Title' }}</title>

        @vite(['resources/css/app.css'])
        
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    </head>
    <body>
        {{ $slot }}

        {{-- Message Pop Up --}}
        @if (session('success'))
            <x-alerts.message :flash="session('success')"/>
        @endif

        @if (session('danger'))
            <x-alerts.error :errors="session('danger')"/>
        @endif

        <script src="/js/scripts.js"></script>
    </body>
</html>
