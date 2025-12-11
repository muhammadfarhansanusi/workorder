<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Work Order System' }}</title>

    @vite('resources/css/app.css')
</head>

<body class="bg-gray-100 text-gray-800 min-h-screen flex flex-col">

    {{-- Include Navbar --}}
    @include('layouts.navbar')

    {{-- Header --}}
    @isset($header)
        <header class="bg-white shadow">
            <div class="max-w-7xl mx-auto py-6 px-6">
                {{ $header }}
            </div>
        </header>
    @endisset

    {{-- Main Content --}}
    <main class="flex-grow max-w-7xl mx-auto py-8 px-6">
        {{ $slot }}
    </main>

    {{-- Include Footer --}}
    @include('layouts.footer')

</body>
</html>
