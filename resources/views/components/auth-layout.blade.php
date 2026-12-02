@props(['title' => null])
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ? $title . ' - ' : '' }}{{ config('app.name') }}</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=poppins:400,500,600,700" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="auth-bg min-h-screen font-sans antialiased" style="background-image: linear-gradient(rgba(40, 60, 28, 0.45), rgba(40, 60, 28, 0.45)), url('{{ asset('images/login-bg.jpg') }}'), linear-gradient(135deg, #4d6b34, #8fb361);">
    <div class="mx-auto flex min-h-screen max-w-6xl flex-col items-center justify-center gap-8 px-6 py-10 md:flex-row md:justify-between">
        <a href="{{ route('home') }}" class="text-4xl font-bold text-white md:flex-1 md:text-center">{{ config('app.name') }}</a>

        <div class="w-full max-w-sm rounded-2xl bg-white p-8 shadow-xl md:flex-1 md:max-w-sm">
            {{ $slot }}
        </div>
    </div>
</body>
</html>
