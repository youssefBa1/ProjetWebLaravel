<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Accueil') · {{ config('app.name') }}</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen flex flex-col bg-stone-50 text-stone-900 antialiased">
    @include('partials.navbar')

    <main class="flex-1 mx-auto w-full max-w-5xl px-6 py-12">
        @if (session('success'))
            <x-alert class="mb-6">{{ session('success') }}</x-alert>
        @endif
        @if ($errors->any())
            <x-alert type="error" class="mb-6">{{ $errors->first() }}</x-alert>
        @endif
        @yield('content')
    </main>

    @include('partials.footer')
</body>
</html>
