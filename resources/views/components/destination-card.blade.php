@props(['destination', 'admin' => false])
<div class="overflow-hidden rounded-xl bg-white shadow-md ring-1 ring-black/5">
    <a href="{{ route('destinations.show', $destination) }}" class="block h-36 overflow-hidden bg-thumb">
        @if ($destination->image_url)
            <img src="{{ $destination->image_url }}" alt="{{ $destination->name }}" loading="lazy" class="h-full w-full object-cover">
        @endif
    </a>

    <div class="flex items-end justify-between gap-2 p-3">
        <a href="{{ route('destinations.show', $destination) }}" class="min-w-0">
            <p class="truncate text-sm font-semibold text-stone-900">{{ $destination->name }}</p>
            <p class="truncate text-xs text-stone-500">{{ $destination->address }}</p>
            <p class="text-xs text-stone-500">{{ $destination->ticket_label }}</p>
        </a>

        @if ($admin)
            <form method="POST" action="{{ route('admin.destinations.destroy', $destination) }}" onsubmit="return confirm('Hapus destinasi ini beserta semua ulasannya?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="shrink-0 rounded bg-danger px-2 py-1 text-[11px] font-medium text-white hover:bg-danger-dark">Hapus destinasi</button>
            </form>
        @endif
    </div>
</div>
