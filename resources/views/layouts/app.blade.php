<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Accueil') · {{ config('app.name') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen antialiased">
    @include('partials.navbar')
    <main class="cp-shell flex-1 py-10 sm:py-14">
        @if (session('success')) <x-alert class="mb-6">{{ session('success') }}</x-alert> @endif
        @if ($errors->any()) <x-alert type="error" class="mb-6">{{ $errors->first() }}</x-alert> @endif
        @yield('content')
    </main>
    @include('partials.footer')
</body>
</html>
