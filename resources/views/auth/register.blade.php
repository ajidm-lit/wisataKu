<x-auth-layout title="Daftar">
    <h1 class="text-center text-xl font-bold text-stone-900">Buat Akun</h1>

    <form method="POST" action="{{ route('register.proses') }}" class="mt-6 space-y-4">
        @csrf

        <div>
            <label for="name" class="label">Username</label>
            <input id="name" name="name" type="text" value="{{ old('name') }}" required autofocus class="input">
            @error('name')<p class="field-error">{{ $message }}</p>@enderror
        </div>

        <div>
            <label for="email" class="label">Email Address</label>
            <input id="email" name="email" type="email" value="{{ old('email') }}" required class="input">
            @error('email')<p class="field-error">{{ $message }}</p>@enderror
        </div>

        <div>
            <label for="password" class="label">Password</label>
            <input id="password" name="password" type="password" required class="input">
            @error('password')<p class="field-error">{{ $message }}</p>@enderror
        </div>

        <div>
            <label for="password_confirmation" class="label">Konfirmasi Password</label>
            <input id="password_confirmation" name="password_confirmation" type="password" required class="input">
        </div>

        <button type="submit" class="btn btn-moss w-full">Daftar</button>
    </form>

    <p class="mt-5 text-center text-xs text-stone-500">
        Sudah punya akun?
        <a href="{{ route('login') }}" class="font-semibold text-moss hover:underline">Sign In</a>
    </p>
</x-auth-layout>
