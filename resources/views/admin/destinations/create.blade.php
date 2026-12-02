<x-layout title="Tambahkan destinasi">
    <div class="mx-auto max-w-lg px-6 py-8">
        <form method="POST" action="{{ route('admin.destinations.store') }}" enctype="multipart/form-data" class="space-y-4 rounded-xl bg-white p-6 shadow-md ring-1 ring-black/5">
            @csrf

            <h1 class="text-base font-bold text-stone-900">Tambahkan destinasi</h1>

            <div>
                <label for="name" class="label">Nama destinasi</label>
                <input id="name" name="name" type="text" value="{{ old('name') }}" required class="input">
                @error('name')<p class="field-error">{{ $message }}</p>@enderror
            </div>

            <div>
                <span class="label">Gambar</span>
                <label for="image" class="relative flex h-28 cursor-pointer items-center justify-center overflow-hidden rounded-lg border border-stone-200 bg-stone-100">
                    <img id="image-preview" alt="Pratinjau gambar" class="absolute inset-0 hidden h-full w-full object-cover">
                    <div id="upload-placeholder" class="flex flex-col items-center gap-2 text-stone-500">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 16V4m0 0l-4 4m4-4l4 4M4 20h16" />
                        </svg>
                        <span class="rounded bg-moss px-2 py-0.5 text-[11px] font-medium text-white">Unggah gambar</span>
                    </div>
                    <input id="image" name="image" type="file" accept="image/png,image/jpeg,image/webp" required class="sr-only">
                </label>
                @error('image')<p class="field-error">{{ $message }}</p>@enderror
            </div>

            <div>
                <label for="address" class="label">Lokasi</label>
                <input id="address" name="address" type="text" value="{{ old('address') }}" required class="input">
                @error('address')<p class="field-error">{{ $message }}</p>@enderror
            </div>

            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label for="ticket_price" class="label">Harga (HTM, Rp)</label>
                    <input id="ticket_price" name="ticket_price" type="number" min="0" value="{{ old('ticket_price', 0) }}" required class="input">
                    @error('ticket_price')<p class="field-error">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label for="trek_length" class="label">Panjang trek (km)</label>
                    <input id="trek_length" name="trek_length" type="number" min="0" step="0.01" value="{{ old('trek_length') }}" placeholder="Kosongkan jika tidak ada" class="input">
                    @error('trek_length')<p class="field-error">{{ $message }}</p>@enderror
                </div>
            </div>

            <div>
                <label for="description" class="label">Deskripsi singkat</label>
                <textarea id="description" name="description" rows="4" required class="input">{{ old('description') }}</textarea>
                @error('description')<p class="field-error">{{ $message }}</p>@enderror
            </div>

            <div class="flex justify-end gap-2">
                <a href="{{ route('home') }}" class="btn btn-outline px-3! py-1! text-xs!">Batal</a>
                <button type="submit" class="btn btn-moss px-3! py-1! text-xs!">Simpan</button>
            </div>
        </form>
    </div>
</x-layout>
