@php($isAdmin = auth()->check() && auth()->user()->isAdmin())
<x-layout :title="$destination->name">
    <div class="mx-auto max-w-4xl px-6 py-6">
        <a href="{{ route('home') }}" class="btn btn-outline px-3! py-1! text-xs!">&larr; Kembali</a>

        <article class="mt-4 overflow-hidden rounded-xl bg-white shadow-md ring-1 ring-black/5">
            <div class="h-64 overflow-hidden bg-thumb">
                @if ($destination->image_url)
                    <img src="{{ $destination->image_url }}" alt="{{ $destination->name }}" class="h-full w-full object-cover">
                @endif
            </div>

            <div class="p-6">
                <h1 class="text-xl font-bold text-stone-900">{{ $destination->name }}</h1>
                <p class="mt-1 text-xs text-stone-600">
                    {{ $destination->address }} &middot; {{ $destination->ticket_label }}
                    @if ($destination->trek_label)
                        &middot; Trek {{ $destination->trek_label }}
                    @endif
                </p>

                <p class="mt-3 whitespace-pre-line text-sm leading-relaxed text-stone-700">{{ $destination->description }}</p>

                <div class="mt-5 flex flex-wrap items-center gap-2">
                    @if ($isAdmin)
                        <span class="rounded-lg bg-stone-100 px-3 py-1.5 text-xs font-medium text-stone-700">👍 {{ $destination->likes_count }}</span>
                        <span class="rounded-lg bg-stone-100 px-3 py-1.5 text-xs font-medium text-stone-700">👎 {{ $destination->dislikes_count }}</span>
                    @elseif (auth()->check())
                        <form method="POST" action="{{ route('destinations.react', $destination) }}">
                            @csrf
                            <input type="hidden" name="type" value="like">
                            <button type="submit" class="btn px-3! py-1.5! text-xs! {{ $myReaction === 'like' ? 'btn-moss' : 'btn-outline' }}">👍 Rekomendasi ({{ $destination->likes_count }})</button>
                        </form>
                        <form method="POST" action="{{ route('destinations.react', $destination) }}">
                            @csrf
                            <input type="hidden" name="type" value="dislike">
                            <button type="submit" class="btn px-3! py-1.5! text-xs! {{ $myReaction === 'dislike' ? 'btn-danger' : 'btn-outline' }}">👎 Kurang cocok ({{ $destination->dislikes_count }})</button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="btn btn-outline px-3! py-1.5! text-xs!">👍 {{ $destination->likes_count }}</a>
                        <a href="{{ route('login') }}" class="btn btn-outline px-3! py-1.5! text-xs!">👎 {{ $destination->dislikes_count }}</a>
                        <span class="text-xs text-stone-500">
                            <a href="{{ route('login') }}" class="font-semibold text-moss hover:underline">Masuk</a> untuk memberi penilaian.
                        </span>
                    @endif
                </div>

                <h2 class="mt-6 text-sm font-semibold text-stone-900">Ulasan pengunjung</h2>

                <div class="mt-2 divide-y divide-stone-100">
                    @forelse ($reviews as $review)
                        <div class="flex items-start gap-3 py-3">
                            <div class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-[#a9d17a] text-xs font-semibold text-moss">
                                {{ mb_strtoupper(mb_substr($review->user->name, 0, 1)) }}
                            </div>

                            <div class="min-w-0 flex-1">
                                <p class="text-xs font-semibold text-stone-900">{{ $review->user->name }}</p>
                                <p class="whitespace-pre-line break-words text-xs text-stone-600">{{ $review->body }}</p>
                            </div>

                            @if ($isAdmin)
                                <form method="POST" action="{{ route('admin.reviews.destroy', $review) }}" onsubmit="return confirm('Hapus ulasan ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="shrink-0 rounded bg-danger px-2 py-1 text-[11px] font-medium text-white hover:bg-danger-dark">Hapus ulasan</button>
                                </form>
                            @endif
                        </div>
                    @empty
                        <p class="py-4 text-xs text-stone-500">Belum ada ulasan.</p>
                    @endforelse
                </div>
            </div>
        </article>

        @unless ($isAdmin)
            <section class="mt-5 rounded-xl bg-white p-6 shadow-md ring-1 ring-black/5">
                <h2 class="text-sm font-semibold text-stone-900">Tambahkan ulasan</h2>

                @auth
                    <form method="POST" action="{{ route('reviews.store', $destination) }}" class="mt-3">
                        @csrf
                        <textarea name="body" rows="3" required class="input" placeholder="Ceritakan pengalamanmu di sini">{{ old('body') }}</textarea>
                        @error('body')<p class="field-error">{{ $message }}</p>@enderror
                        <button type="submit" class="btn btn-moss mt-3 px-4! py-1.5! text-xs!">Tambahkan ulasan</button>
                    </form>
                @else
                    <p class="mt-2 text-xs text-stone-600">
                        <a href="{{ route('login') }}" class="font-semibold text-moss hover:underline">Masuk</a>
                        atau
                        <a href="{{ route('register') }}" class="font-semibold text-moss hover:underline">daftar</a>
                        untuk menulis ulasan.
                    </p>
                @endauth
            </section>
        @endunless
    </div>
</x-layout>
