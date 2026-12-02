<x-layout title="Hasil Pencarian">
    <div class="mx-auto max-w-4xl px-6 py-8">
        <form method="GET" action="{{ route('search') }}" class="flex gap-3">
            <input type="text" name="q" value="{{ $q }}" placeholder="Cari destinasi" class="input py-3! text-base!">
            <button type="submit" class="btn btn-moss px-8! text-base!">Cari</button>
        </form>

        <h1 class="mt-6 text-sm font-semibold text-stone-900">
            @if ($q !== '')
                Hasil Pencarian “{{ $q }}”
            @else
                Semua Destinasi
            @endif
        </h1>
        <p class="text-xs text-stone-500">{{ $destinations->total() }} destinasi ditemukan</p>

        <div class="mt-4 space-y-3">
            @forelse ($destinations as $destination)
                <div class="flex items-center gap-4 rounded-xl bg-white p-3 shadow-md ring-1 ring-black/5">
                    <a href="{{ route('destinations.show', $destination) }}" class="block h-16 w-24 shrink-0 overflow-hidden rounded-lg bg-thumb">
                        @if ($destination->image_url)
                            <img src="{{ $destination->image_url }}" alt="{{ $destination->name }}" loading="lazy" class="h-full w-full object-cover">
                        @endif
                    </a>

                    <div class="min-w-0 flex-1">
                        <p class="truncate text-sm font-semibold text-stone-900">{{ $destination->name }}</p>
                        <p class="truncate text-xs text-stone-500">{{ $destination->address }}</p>
                        <p class="text-xs text-stone-500">{{ $destination->ticket_label }}</p>
                    </div>

                    <a href="{{ route('destinations.show', $destination) }}" class="btn btn-moss px-4! py-1.5! text-xs!">Lihat destinasi</a>
                </div>
            @empty
                <p class="rounded-xl bg-white p-10 text-center text-sm text-stone-500 ring-1 ring-black/5">Tidak ada destinasi yang cocok.</p>
            @endforelse
        </div>

        <div class="mt-6">
            {{ $destinations->links() }}
        </div>
    </div>
</x-layout>
