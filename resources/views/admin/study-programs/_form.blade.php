@php
    $isEdit = $program->exists;
    $action = $isEdit ? route('admin.study-programs.update', $program) : route('admin.study-programs.store');
@endphp

<form method="POST" action="{{ $action }}" class="flex flex-col gap-5">
    @csrf
    @if ($isEdit)
        @method('PUT')
    @endif

    <div class="bg-surface border border-outline-variant rounded-panel p-5 max-w-3xl flex flex-col gap-4">
        <div class="flex flex-col gap-1.5">
            <label for="name" class="font-label text-label-md text-navy-deep">Nama Program Studi <span class="text-red-600">*</span></label>
            <input id="name" name="name" type="text" value="{{ old('name', $program->name) }}" required maxlength="255"
                class="w-full px-3.5 py-2.5 rounded-button border {{ $errors->has('name') ? 'border-red-500' : 'border-outline-variant' }} bg-surface text-body-md focus:outline-none focus:border-navy-deep">
            @error('name') <p class="font-body text-body-sm text-red-700">{{ $message }}</p> @enderror
        </div>

        <div class="flex flex-col gap-1.5">
            <label for="slug" class="font-label text-label-md text-navy-deep">Slug</label>
            <input id="slug" name="slug" type="text" value="{{ old('slug', $program->slug) }}" maxlength="255" placeholder="Kosongkan untuk dibuat otomatis dari nama"
                class="w-full px-3.5 py-2.5 rounded-button border {{ $errors->has('slug') ? 'border-red-500' : 'border-outline-variant' }} bg-surface text-body-md font-mono focus:outline-none focus:border-navy-deep">
            @error('slug') <p class="font-body text-body-sm text-red-700">{{ $message }}</p> @enderror
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div class="flex flex-col gap-1.5">
                <label for="degree" class="font-label text-label-md text-navy-deep">Jenjang <span class="text-red-600">*</span></label>
                <select id="degree" name="degree" required
                    class="w-full px-3.5 py-2.5 rounded-button border {{ $errors->has('degree') ? 'border-red-500' : 'border-outline-variant' }} bg-surface text-body-md focus:outline-none focus:border-navy-deep">
                    @foreach (['D3', 'S1', 'S2'] as $degree)
                        <option value="{{ $degree }}" @selected(old('degree', $program->degree) === $degree)>{{ $degree }}</option>
                    @endforeach
                </select>
                @error('degree') <p class="font-body text-body-sm text-red-700">{{ $message }}</p> @enderror
            </div>

            <div class="flex flex-col gap-1.5">
                <label for="sort_order" class="font-label text-label-md text-navy-deep">Urutan Tampilan <span class="text-red-600">*</span></label>
                <input id="sort_order" name="sort_order" type="number" min="0" step="1" value="{{ old('sort_order', $program->sort_order ?? 0) }}" required
                    class="w-full px-3.5 py-2.5 rounded-button border {{ $errors->has('sort_order') ? 'border-red-500' : 'border-outline-variant' }} bg-surface text-body-md focus:outline-none focus:border-navy-deep">
                @error('sort_order') <p class="font-body text-body-sm text-red-700">{{ $message }}</p> @enderror
            </div>
        </div>

        <div class="flex flex-col gap-1.5">
            <label for="faculty" class="font-label text-label-md text-navy-deep">Fakultas <span class="text-red-600">*</span></label>
            <input id="faculty" name="faculty" type="text" value="{{ old('faculty', $program->faculty) }}" required maxlength="255"
                class="w-full px-3.5 py-2.5 rounded-button border {{ $errors->has('faculty') ? 'border-red-500' : 'border-outline-variant' }} bg-surface text-body-md focus:outline-none focus:border-navy-deep">
            @error('faculty') <p class="font-body text-body-sm text-red-700">{{ $message }}</p> @enderror
        </div>

        <div class="flex flex-col gap-1.5">
            <label for="description" class="font-label text-label-md text-navy-deep">Deskripsi</label>
            <textarea id="description" name="description" rows="5"
                class="w-full px-3.5 py-2.5 rounded-button border {{ $errors->has('description') ? 'border-red-500' : 'border-outline-variant' }} bg-surface text-body-md focus:outline-none focus:border-navy-deep">{{ old('description', $program->description) }}</textarea>
            @error('description') <p class="font-body text-body-sm text-red-700">{{ $message }}</p> @enderror
        </div>

        <div class="flex flex-col gap-1.5">
            <label class="inline-flex items-center gap-2 font-label text-label-md text-navy-deep">
                <input type="hidden" name="is_active" value="0">
                <input type="checkbox" name="is_active" value="1" @checked((string) old('is_active', $program->is_active ? '1' : '0') === '1') class="rounded border-outline-variant">
                Tampilkan di halaman publik (aktif)
            </label>
            @error('is_active') <p class="font-body text-body-sm text-red-700">{{ $message }}</p> @enderror
        </div>
    </div>

    <div class="flex flex-col sm:flex-row gap-3">
        <button type="submit" class="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-button bg-navy-deep text-on-navy-deep font-label text-label-lg hover:bg-navy-royal transition-colors duration-[120ms]">
            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">save</span>
            Simpan Program Studi
        </button>
        <a href="{{ route('admin.study-programs.index') }}" class="inline-flex items-center justify-center px-5 py-2.5 rounded-button border border-outline-variant bg-surface text-navy-deep font-label text-label-lg hover:bg-surface-container-low">Batal</a>
    </div>
</form>
