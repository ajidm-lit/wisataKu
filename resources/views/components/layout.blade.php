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
<body class="flex min-h-screen flex-col bg-page font-sans text-stone-900 antialiased">
    <header class="border-b border-stone-200 bg-white">
        <nav class="mx-auto flex max-w-6xl items-center justify-between px-6 py-2.5">
            <a href="{{ route('home') }}" class="text-sm font-bold text-moss">{{ config('app.name') }}</a>

            <div class="flex items-center gap-3">
                @auth
                    @if (auth()->user()->isAdmin())
                        <span class="rounded-md bg-moss px-2 py-0.5 text-[11px] font-medium text-white">Admin</span>
                    @else
                        <span class="text-xs text-stone-700">Halo, {{ auth()->user()->name }}</span>
                    @endif

                    <button type="button" data-logout-open class="btn btn-outline px-3! py-1! text-xs!">Logout</button>
                @else
                    <a href="{{ route('login') }}" class="text-xs font-medium text-stone-700 hover:underline">Masuk</a>
                    <a href="{{ route('register') }}" class="btn btn-moss px-3! py-1! text-xs!">Daftar</a>
                @endauth
            </div>
        </nav>
    </header>

    <main class="flex-1">
        @if (session('success'))
            <div class="mx-auto mt-4 max-w-5xl px-6">
                <div class="rounded-lg bg-[#e6efd6] px-4 py-2.5 text-xs text-moss ring-1 ring-moss/20">
                    {{ session('success') }}
                </div>
            </div>
        @endif

        {{ $slot }}
    </main>

    @auth
        <div id="logout-modal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/40 p-4">
            <div class="w-full max-w-md rounded-xl bg-white p-8 text-center shadow-xl">
                <h2 class="text-xl font-bold text-stone-900">Keluar dari akun?</h2>
                <p class="mt-1 text-stone-700">Apakah Anda yakin ingin keluar?</p>

                <div class="mt-6 flex justify-center gap-3">
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="btn btn-danger px-8! text-base!">Yakin</button>
                    </form>
                    <button type="button" data-logout-close class="btn btn-outline px-6! text-base!">Tidak, Kembali</button>
                </div>
            </div>
        </div>
    @endauth
</body>
</html>
