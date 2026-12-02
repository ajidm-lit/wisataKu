<x-auth-layout title="Masuk">
    <h1 class="text-center text-xl font-bold text-stone-900">Selamat Datang!</h1>

    <form method="POST" action="{{ route('login.proses') }}" class="mt-6 space-y-4">
        @csrf

        <div>
            <label for="email" class="label">Email Address</label>
            <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus class="input">
            @error('email')<p class="field-error">{{ $message }}</p>@enderror
        </div>

        <div>
            <label for="password" class="label">Password</label>
            <input id="password" name="password" type="password" required class="input">
            @error('password')<p class="field-error">{{ $message }}</p>@enderror
        </div>

        <label class="flex items-center gap-2 text-[11px] text-stone-600">
            <input type="checkbox" name="remember" class="rounded border-stone-300 text-moss">
            Remember me
        </label>

        <button type="submit" class="btn btn-moss w-full">Sign In</button>
    </form>

    <p class="mt-5 text-center text-xs text-stone-500">
        Belum punya akun?
        <a href="{{ route('register') }}" class="font-semibold text-moss hover:underline">Daftar</a>
    </p>
</x-auth-layout>
