@php
    $isEdit = $facility->exists;
    $action = $isEdit ? route('admin.facilities.update', $facility) : route('admin.facilities.store');
@endphp

<form method="POST" action="{{ $action }}" enctype="multipart/form-data" class="flex flex-col gap-5">
    @csrf
    @if ($isEdit)
        @method('PUT')
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-5">
        <div class="lg:col-span-2 bg-surface border border-outline-variant rounded-panel p-5 flex flex-col gap-4">
            <div class="flex flex-col gap-1.5">
                <label for="name" class="font-label text-label-md text-navy-deep">Nama Fasilitas <span class="text-red-600">*</span></label>
                <input id="name" name="name" type="text" value="{{ old('name', $facility->name) }}" required maxlength="255"
                    class="w-full px-3.5 py-2.5 rounded-button border {{ $errors->has('name') ? 'border-red-500' : 'border-outline-variant' }} bg-surface text-body-md focus:outline-none focus:border-navy-deep">
                @error('name') <p class="font-body text-body-sm text-red-700">{{ $message }}</p> @enderror
            </div>

            <div class="flex flex-col gap-1.5">
                <label for="slug" class="font-label text-label-md text-navy-deep">Slug</label>
                <input id="slug" name="slug" type="text" value="{{ old('slug', $facility->slug) }}" maxlength="255" placeholder="Kosongkan untuk dibuat otomatis dari nama"
                    class="w-full px-3.5 py-2.5 rounded-button border {{ $errors->has('slug') ? 'border-red-500' : 'border-outline-variant' }} bg-surface text-body-md font-mono focus:outline-none focus:border-navy-deep">
                @error('slug') <p class="font-body text-body-sm text-red-700">{{ $message }}</p> @enderror
            </div>

            <div class="flex flex-col gap-1.5">
                <label for="description" class="font-label text-label-md text-navy-deep">Deskripsi</label>
                <textarea id="description" name="description" rows="6"
                    class="w-full px-3.5 py-2.5 rounded-button border {{ $errors->has('description') ? 'border-red-500' : 'border-outline-variant' }} bg-surface text-body-md focus:outline-none focus:border-navy-deep">{{ old('description', $facility->description) }}</textarea>
                @error('description') <p class="font-body text-body-sm text-red-700">{{ $message }}</p> @enderror
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 items-start">
                <div class="flex flex-col gap-1.5">
                    <label for="sort_order" class="font-label text-label-md text-navy-deep">Urutan Tampilan <span class="text-red-600">*</span></label>
                    <input id="sort_order" name="sort_order" type="number" min="0" step="1" value="{{ old('sort_order', $facility->sort_order ?? 0) }}" required
                        class="w-full px-3.5 py-2.5 rounded-button border {{ $errors->has('sort_order') ? 'border-red-500' : 'border-outline-variant' }} bg-surface text-body-md focus:outline-none focus:border-navy-deep">
                    @error('sort_order') <p class="font-body text-body-sm text-red-700">{{ $message }}</p> @enderror
                </div>

                <div class="flex flex-col gap-1.5">
                    <span class="font-label text-label-md text-navy-deep">Status Tampil</span>
                    <label class="inline-flex items-center gap-2 font-body text-body-md text-on-surface min-h-[42px]">
                        <input type="hidden" name="is_active" value="0">
                        <input type="checkbox" name="is_active" value="1" @checked((string) old('is_active', $facility->is_active ? '1' : '0') === '1') class="rounded border-outline-variant">
                        Tampilkan di halaman publik (aktif)
                    </label>
                    @error('is_active') <p class="font-body text-body-sm text-red-700">{{ $message }}</p> @enderror
                </div>
            </div>
        </div>

        <div class="bg-surface border border-outline-variant rounded-panel p-5 flex flex-col gap-4 h-fit">
            <h2 class="font-title text-title-md text-navy-deep">Gambar Fasilitas</h2>

            @if ($facility->image && \Illuminate\Support\Facades\Storage::exists($facility->image))
                <img
                    src="{{ \Illuminate\Support\Facades\Storage::url($facility->image) }}"
                    alt="Gambar fasilitas {{ $facility->name }}"
                    class="w-full h-40 object-cover rounded-button border border-outline-variant"
                >
            @endif

            <div class="flex flex-col gap-1.5">
                <label for="image" class="font-label text-label-md text-navy-deep">Unggah Gambar</label>
                <input id="image" name="image" type="file" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"
                    class="block w-full text-body-sm text-on-surface file:mr-3 file:px-3 file:py-2 file:rounded-button file:border-0 file:bg-navy-deep file:text-on-navy-deep file:font-label file:text-label-md">
                <p class="font-body text-body-sm text-on-surface-variant">Format JPG, PNG, atau WebP. Maksimal 2 MB.</p>
                @error('image') <p class="font-body text-body-sm text-red-700">{{ $message }}</p> @enderror
            </div>
        </div>
    </div>

    <div class="flex flex-col sm:flex-row gap-3">
        <button type="submit" class="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-button bg-navy-deep text-on-navy-deep font-label text-label-lg hover:bg-navy-royal transition-colors duration-[120ms]">
            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">save</span>
            Simpan Fasilitas
        </button>
        <a href="{{ route('admin.facilities.index') }}" class="inline-flex items-center justify-center px-5 py-2.5 rounded-button border border-outline-variant bg-surface text-navy-deep font-label text-label-lg hover:bg-surface-container-low">Batal</a>
    </div>
</form>
