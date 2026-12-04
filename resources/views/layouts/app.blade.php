<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Accueil') · {{ config('app.name') }}</title>

    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen flex flex-col bg-stone-50 text-stone-900 antialiased">
    @include('partials.navbar')

    <main class="flex-1 mx-auto w-full max-w-5xl px-6 py-12">
        @yield('content')
    </main>

    @include('partials.footer')
</body>
</html>
