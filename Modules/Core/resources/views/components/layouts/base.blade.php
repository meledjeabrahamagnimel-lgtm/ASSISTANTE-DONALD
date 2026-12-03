<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#000000">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
    <meta name="apple-mobile-web-app-title" content="Donalde">
    <title>{{ isset($titre) ? $titre.' · ' : '' }}Donalde</title>
    <meta name="description" content="Donalde, secrétaire générale IA : un seul planning, un suivi dynamique, une plume.">
    <link rel="manifest" href="{{ asset('manifest.webmanifest') }}">
    <link rel="icon" href="{{ asset('images/icone.svg') }}" type="image/svg+xml">
    <link rel="apple-touch-icon" href="{{ asset('images/icone-192.png') }}">
    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="grille min-h-screen antialiased">
    {{ $slot }}

    <div class="fixed right-4 bottom-24 md:bottom-4 z-[70] flex flex-col gap-2 w-[min(380px,calc(100%-32px))]" id="toasts" aria-live="polite">
        @if(session('succes'))
            <div class="toast t-ok" data-auto-close><x-core::icone nom="check" class="text-ok" /><span>{{ session('succes') }}</span></div>
        @endif
        @if(session('alerte'))
            <div class="toast t-alerte" data-auto-close><x-core::icone nom="alerte" class="text-alerte" /><span>{{ session('alerte') }}</span></div>
        @endif
    </div>
</body>
</html>
