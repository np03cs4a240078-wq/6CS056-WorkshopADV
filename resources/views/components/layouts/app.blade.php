@props(['title' => 'Home'])

<!DOCTYPE html>
<html lang="en">
<head>
   @vite(['resources/css/app.css', 'resources/js/app.js'])
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title }} | Training Institute</title>
</head>
<body>
    <x-navbar />
    <main class="container">
        <x-alert />
        {{ $slot }}
    </main>
    <x-footer />
</body>
</html