@php
    $isEdit = $user->exists;
    $action = $isEdit ? route('admin.users.update', $user) : route('admin.users.store');
@endphp

<form method="POST" action="{{ $action }}" class="flex flex-col gap-5">
    @csrf
    @if ($isEdit)
        @method('PUT')
    @endif

    <div class="bg-surface border border-outline-variant rounded-panel p-5 max-w-3xl flex flex-col gap-4">
        <div class="flex flex-col gap-1.5">
            <label for="name" class="font-label text-label-md text-navy-deep">Nama Lengkap <span class="text-red-600">*</span></label>
            <input id="name" name="name" type="text" value="{{ old('name', $user->name) }}" required maxlength="255"
                class="w-full px-3.5 py-2.5 rounded-button border {{ $errors->has('name') ? 'border-red-500' : 'border-outline-variant' }} bg-surface text-body-md focus:outline-none focus:border-navy-deep">
            @error('name') <p class="font-body text-body-sm text-red-700">{{ $message }}</p> @enderror
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div class="flex flex-col gap-1.5">
                <label for="email" class="font-label text-label-md text-navy-deep">Email <span class="text-red-600">*</span></label>
                <input id="email" name="email" type="email" value="{{ old('email', $user->email) }}" required maxlength="255"
                    class="w-full px-3.5 py-2.5 rounded-button border {{ $errors->has('email') ? 'border-red-500' : 'border-outline-variant' }} bg-surface text-body-md focus:outline-none focus:border-navy-deep">
                @error('email') <p class="font-body text-body-sm text-red-700">{{ $message }}</p> @enderror
            </div>

            <div class="flex flex-col gap-1.5">
                <label for="role" class="font-label text-label-md text-navy-deep">Peran <span class="text-red-600">*</span></label>
                <select id="role" name="role" required
                    class="w-full px-3.5 py-2.5 rounded-button border {{ $errors->has('role') ? 'border-red-500' : 'border-outline-variant' }} bg-surface text-body-md focus:outline-none focus:border-navy-deep">
                    <option value="editor" @selected(old('role', $user->role) === 'editor')>Editor (berita &amp; pengumuman)</option>
                    <option value="admin" @selected(old('role', $user->role) === 'admin')>Admin (semua modul)</option>
                </select>
                @error('role') <p class="font-body text-body-sm text-red-700">{{ $message }}</p> @enderror
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div class="flex flex-col gap-1.5">
                <label for="password" class="font-label text-label-md text-navy-deep">
                    Kata Sandi @if (! $isEdit)<span class="text-red-600">*</span>@endif
                </label>
                <input id="password" name="password" type="password" autocomplete="new-password" @required(! $isEdit) minlength="8"
                    class="w-full px-3.5 py-2.5 rounded-button border {{ $errors->has('password') ? 'border-red-500' : 'border-outline-variant' }} bg-surface text-body-md focus:outline-none focus:border-navy-deep">
                <p class="font-body text-body-sm text-on-surface-variant">
                    {{ $isEdit ? 'Kosongkan bila tidak ingin mengubah kata sandi.' : 'Minimal 8 karakter.' }}
                </p>
                @error('password') <p class="font-body text-body-sm text-red-700">{{ $message }}</p> @enderror
            </div>

            <div class="flex flex-col gap-1.5">
                <label for="password_confirmation" class="font-label text-label-md text-navy-deep">Konfirmasi Kata Sandi</label>
                <input id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password"
                    class="w-full px-3.5 py-2.5 rounded-button border border-outline-variant bg-surface text-body-md focus:outline-none focus:border-navy-deep">
            </div>
        </div>
    </div>

    <div class="flex flex-col sm:flex-row gap-3">
        <button type="submit" class="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-button bg-navy-deep text-on-navy-deep font-label text-label-lg hover:bg-navy-royal transition-colors duration-[120ms]">
            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">save</span>
            Simpan Pengguna
        </button>
        <a href="{{ route('admin.users.index') }}" class="inline-flex items-center justify-center px-5 py-2.5 rounded-button border border-outline-variant bg-surface text-navy-deep font-label text-label-lg hover:bg-surface-container-low">Batal</a>
    </div>
</form>
