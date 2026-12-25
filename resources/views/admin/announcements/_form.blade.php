@php
    $isEdit = $announcement->exists;
    $action = $isEdit ? route('admin.announcements.update', $announcement) : route('admin.announcements.store');
@endphp

<form method="POST" action="{{ $action }}" class="flex flex-col gap-5">
    @csrf
    @if ($isEdit)
        @method('PUT')
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-5">
        <div class="lg:col-span-2 bg-surface border border-outline-variant rounded-panel p-5 flex flex-col gap-4">
            <div class="flex flex-col gap-1.5">
                <label for="title" class="font-label text-label-md text-navy-deep">Judul <span class="text-red-600">*</span></label>
                <input id="title" name="title" type="text" value="{{ old('title', $announcement->title) }}" required maxlength="255"
                    class="w-full px-3.5 py-2.5 rounded-button border {{ $errors->has('title') ? 'border-red-500' : 'border-outline-variant' }} bg-surface text-body-md focus:outline-none focus:border-navy-deep">
                @error('title') <p class="font-body text-body-sm text-red-700">{{ $message }}</p> @enderror
            </div>

            <div class="flex flex-col gap-1.5">
                <label for="slug" class="font-label text-label-md text-navy-deep">Slug</label>
                <input id="slug" name="slug" type="text" value="{{ old('slug', $announcement->slug) }}" maxlength="255"
                    placeholder="Kosongkan untuk dibuat otomatis dari judul"
                    class="w-full px-3.5 py-2.5 rounded-button border {{ $errors->has('slug') ? 'border-red-500' : 'border-outline-variant' }} bg-surface text-body-md font-mono focus:outline-none focus:border-navy-deep">
                <p class="font-body text-body-sm text-on-surface-variant">Gunakan huruf kecil, angka, dan tanda hubung. Kosongkan agar diisi otomatis.</p>
                @error('slug') <p class="font-body text-body-sm text-red-700">{{ $message }}</p> @enderror
            </div>

            <div class="flex flex-col gap-1.5">
                <label for="body" class="font-label text-label-md text-navy-deep">Isi Pengumuman <span class="text-red-600">*</span></label>
                <textarea id="body" name="body" rows="14" required
                    class="w-full px-3.5 py-2.5 rounded-button border {{ $errors->has('body') ? 'border-red-500' : 'border-outline-variant' }} bg-surface text-body-md focus:outline-none focus:border-navy-deep">{{ old('body', $announcement->body) }}</textarea>
                <p class="font-body text-body-sm text-on-surface-variant">Pisahkan antarparagraf dengan satu baris kosong.</p>
                @error('body') <p class="font-body text-body-sm text-red-700">{{ $message }}</p> @enderror
            </div>
        </div>

        <div class="bg-surface border border-outline-variant rounded-panel p-5 flex flex-col gap-4 h-fit">
            <h2 class="font-title text-title-md text-navy-deep">Publikasi</h2>

            <div class="flex flex-col gap-1.5">
                <label for="priority" class="font-label text-label-md text-navy-deep">Prioritas <span class="text-red-600">*</span></label>
                <select id="priority" name="priority" required
                    class="w-full px-3.5 py-2.5 rounded-button border {{ $errors->has('priority') ? 'border-red-500' : 'border-outline-variant' }} bg-surface text-body-md focus:outline-none focus:border-navy-deep">
                    <option value="normal" @selected(old('priority', $announcement->priority) === 'normal')>Normal</option>
                    <option value="penting" @selected(old('priority', $announcement->priority) === 'penting')>Penting</option>
                </select>
                @error('priority') <p class="font-body text-body-sm text-red-700">{{ $message }}</p> @enderror
            </div>

            <div class="flex flex-col gap-1.5">
                <label for="status" class="font-label text-label-md text-navy-deep">Status <span class="text-red-600">*</span></label>
                <select id="status" name="status" required
                    class="w-full px-3.5 py-2.5 rounded-button border {{ $errors->has('status') ? 'border-red-500' : 'border-outline-variant' }} bg-surface text-body-md focus:outline-none focus:border-navy-deep">
                    <option value="draft" @selected(old('status', $announcement->status) === 'draft')>Draf</option>
                    <option value="published" @selected(old('status', $announcement->status) === 'published')>Terbit</option>
                </select>
                @error('status') <p class="font-body text-body-sm text-red-700">{{ $message }}</p> @enderror
            </div>

            <div class="flex flex-col gap-1.5">
                <label for="published_at" class="font-label text-label-md text-navy-deep">Tanggal Terbit</label>
                <input id="published_at" name="published_at" type="datetime-local"
                    value="{{ old('published_at', $announcement->published_at?->format('Y-m-d\TH:i')) }}"
                    class="w-full px-3.5 py-2.5 rounded-button border {{ $errors->has('published_at') ? 'border-red-500' : 'border-outline-variant' }} bg-surface text-body-md focus:outline-none focus:border-navy-deep">
                <p class="font-body text-body-sm text-on-surface-variant">Wajib diisi bila status pengumuman Terbit.</p>
                @error('published_at') <p class="font-body text-body-sm text-red-700">{{ $message }}</p> @enderror
            </div>
        </div>
    </div>

    <div class="flex flex-col sm:flex-row gap-3">
        <button type="submit" class="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-button bg-navy-deep text-on-navy-deep font-label text-label-lg hover:bg-navy-royal transition-colors duration-[120ms]">
            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">save</span>
            Simpan Pengumuman
        </button>
        <a href="{{ route('admin.announcements.index') }}" class="inline-flex items-center justify-center px-5 py-2.5 rounded-button border border-outline-variant bg-surface text-navy-deep font-label text-label-lg hover:bg-surface-container-low">
            Batal
        </a>
    </div>
</form>
