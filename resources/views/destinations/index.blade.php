@php($isAdmin = auth()->check() && auth()->user()->isAdmin())
<x-layout title="Beranda">
    <section class="bg-hero">
        <div class="mx-auto max-w-3xl px-6 py-8 text-center">
            <h1 class="text-xl font-bold text-white">Mau wisata alam ke mana?</h1>

            <form method="GET" action="{{ route('search') }}" class="mx-auto mt-3 flex max-w-md gap-2">
                <input type="text" name="q" placeholder="Cari destinasi" class="input py-1.5! text-xs!">
                <button type="submit" class="btn btn-moss px-4! py-1.5! text-xs!">Cari</button>
            </form>
        </div>
    </section>

    <section class="mx-auto max-w-5xl px-6 py-8">
        <h2 class="text-base font-semibold text-stone-900">Destinasi</h2>

        <div class="mt-4 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
            @if ($isAdmin && $destinations->onFirstPage())
                <a href="{{ route('admin.destinations.create') }}" class="flex min-h-48 flex-col items-center justify-center gap-3 rounded-xl border-2 border-dashed border-moss/30 bg-[#e6efd6] text-moss transition hover:bg-[#dde9c9]">
                    <span class="flex h-10 w-10 items-center justify-center rounded-full bg-moss text-2xl leading-none text-white">+</span>
                    <span class="text-sm font-medium">Tambah destinasi</span>
                </a>
            @endif

            @foreach ($destinations as $destination)
                <x-destination-card :destination="$destination" :admin="$isAdmin" />
            @endforeach
        </div>

        @if ($destinations->isEmpty() && !$isAdmin)
            <p class="mt-6 rounded-xl bg-white p-10 text-center text-sm text-stone-500 ring-1 ring-black/5">Belum ada destinasi.</p>
        @endif

        <div class="mt-8">
            {{ $destinations->links() }}
        </div>
    </section>
</x-layout>
