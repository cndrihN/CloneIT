<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $pageTitle ?? 'Graphite - Code review for the age of AI' }}</title>
    <meta name="description" content="{{ $pageDescription ?? 'The next generation of code review. Graphite is the AI code review platform where teams ship higher quality code, faster.' }}">
    <link rel="icon" href="{{ asset('images/favicon-32.png') }}" sizes="32x32">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @yield('styles')
    @yield('head')
</head>
<body class="bg-gray-900 text-gray-100 antialiased">

    @include('partials.nav')

    <main>
        @yield('content')
    </main>

    @include('partials.footer')

    @yield('scripts')
</body>
</html>
