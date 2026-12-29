<x-layouts.admin :title="$title">
    <div class="flex flex-col gap-5">
        <div>
            <h1 class="font-headline text-headline-md text-navy-deep">Pengaturan Situs</h1>
            <p class="font-body text-body-md text-on-surface-variant mt-1">Ubah konten beranda, sambutan rektor, visi-misi, dan kontak institusi.</p>
        </div>

        <form method="POST" action="{{ route('admin.settings.update') }}" enctype="multipart/form-data" class="flex flex-col gap-6">
            @csrf
            @method('PUT')

            {{-- Hero Beranda --}}
            <section class="bg-surface border border-outline-variant rounded-panel p-5 flex flex-col gap-4">
                <h2 class="font-headline text-title-lg text-navy-deep">Hero Beranda</h2>

                <div class="flex flex-col gap-1.5">
                    <label for="hero_title" class="font-label text-label-md text-navy-deep">Judul Hero <span class="text-red-600">*</span></label>
                    <input id="hero_title" name="hero_title" type="text" value="{{ old('hero_title', $settings['hero_title'] ?? '') }}" required maxlength="255"
                        class="w-full px-3.5 py-2.5 rounded-button border {{ $errors->has('hero_title') ? 'border-red-500' : 'border-outline-variant' }} bg-surface text-body-md focus:outline-none focus:border-navy-deep">
                    @error('hero_title') <p class="font-body text-body-sm text-red-700">{{ $message }}</p> @enderror
                </div>

                <div class="flex flex-col gap-1.5">
                    <label for="hero_subtitle" class="font-label text-label-md text-navy-deep">Subjudul Hero <span class="text-red-600">*</span></label>
                    <textarea id="hero_subtitle" name="hero_subtitle" rows="3" required maxlength="255"
                        class="w-full px-3.5 py-2.5 rounded-button border {{ $errors->has('hero_subtitle') ? 'border-red-500' : 'border-outline-variant' }} bg-surface text-body-md focus:outline-none focus:border-navy-deep">{{ old('hero_subtitle', $settings['hero_subtitle'] ?? '') }}</textarea>
                    @error('hero_subtitle') <p class="font-body text-body-sm text-red-700">{{ $message }}</p> @enderror
                </div>
            </section>

            {{-- Sambutan Rektor --}}
            <section class="bg-surface border border-outline-variant rounded-panel p-5 flex flex-col gap-4">
                <h2 class="font-headline text-title-lg text-navy-deep">Sambutan Rektor</h2>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="flex flex-col gap-1.5">
                        <label for="rector_name" class="font-label text-label-md text-navy-deep">Nama Rektor <span class="text-red-600">*</span></label>
                        <input id="rector_name" name="rector_name" type="text" value="{{ old('rector_name', $settings['rector_name'] ?? '') }}" required maxlength="255"
                            class="w-full px-3.5 py-2.5 rounded-button border {{ $errors->has('rector_name') ? 'border-red-500' : 'border-outline-variant' }} bg-surface text-body-md focus:outline-none focus:border-navy-deep">
                        @error('rector_name') <p class="font-body text-body-sm text-red-700">{{ $message }}</p> @enderror
                    </div>

                    <div class="flex flex-col gap-1.5">
                        <label for="rector_title" class="font-label text-label-md text-navy-deep">Jabatan Rektor</label>
                        <input id="rector_title" name="rector_title" type="text" value="{{ old('rector_title', $settings['rector_title'] ?? '') }}" maxlength="255"
                            class="w-full px-3.5 py-2.5 rounded-button border {{ $errors->has('rector_title') ? 'border-red-500' : 'border-outline-variant' }} bg-surface text-body-md focus:outline-none focus:border-navy-deep">
                        @error('rector_title') <p class="font-body text-body-sm text-red-700">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div class="flex flex-col gap-1.5">
                    <label for="rector_welcome" class="font-label text-label-md text-navy-deep">Kutipan Sambutan <span class="text-red-600">*</span></label>
                    <textarea id="rector_welcome" name="rector_welcome" rows="5" required
                        class="w-full px-3.5 py-2.5 rounded-button border {{ $errors->has('rector_welcome') ? 'border-red-500' : 'border-outline-variant' }} bg-surface text-body-md focus:outline-none focus:border-navy-deep">{{ old('rector_welcome', $settings['rector_welcome'] ?? '') }}</textarea>
                    @error('rector_welcome') <p class="font-body text-body-sm text-red-700">{{ $message }}</p> @enderror
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 items-start">
                    <div class="md:col-span-2 flex flex-col gap-1.5">
                        <label for="rector_photo" class="font-label text-label-md text-navy-deep">Foto Rektor</label>
                        <input id="rector_photo" name="rector_photo" type="file" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"
                            class="block w-full text-body-sm text-on-surface file:mr-3 file:px-3 file:py-2 file:rounded-button file:border-0 file:bg-navy-deep file:text-on-navy-deep file:font-label file:text-label-md">
                        <p class="font-body text-body-sm text-on-surface-variant">Format JPG, PNG, atau WebP. Maksimal 2 MB. Kosongkan bila tidak mengganti foto.</p>
                        @error('rector_photo') <p class="font-body text-body-sm text-red-700">{{ $message }}</p> @enderror
                    </div>

                    @if (! empty($settings['rector_photo']) && \Illuminate\Support\Facades\Storage::exists($settings['rector_photo']))
                        <img
                            src="{{ \Illuminate\Support\Facades\Storage::url($settings['rector_photo']) }}"
                            alt="Foto rektor {{ $settings['rector_name'] ?? '' }}"
                            class="w-28 h-28 object-cover rounded-full border-2 border-gold"
                        >
                    @endif
                </div>
            </section>

            {{-- Visi dan Misi --}}
            <section class="bg-surface border border-outline-variant rounded-panel p-5 flex flex-col gap-4">
                <h2 class="font-headline text-title-lg text-navy-deep">Visi &amp; Misi</h2>

                <div class="flex flex-col gap-1.5">
                    <label for="visi" class="font-label text-label-md text-navy-deep">Visi <span class="text-red-600">*</span></label>
                    <textarea id="visi" name="visi" rows="4" required
                        class="w-full px-3.5 py-2.5 rounded-button border {{ $errors->has('visi') ? 'border-red-500' : 'border-outline-variant' }} bg-surface text-body-md focus:outline-none focus:border-navy-deep">{{ old('visi', $settings['visi'] ?? '') }}</textarea>
                    @error('visi') <p class="font-body text-body-sm text-red-700">{{ $message }}</p> @enderror
                </div>

                <div class="flex flex-col gap-1.5">
                    <label for="misi" class="font-label text-label-md text-navy-deep">Misi <span class="text-red-600">*</span></label>
                    <textarea id="misi" name="misi" rows="7" required
                        class="w-full px-3.5 py-2.5 rounded-button border {{ $errors->has('misi') ? 'border-red-500' : 'border-outline-variant' }} bg-surface text-body-md focus:outline-none focus:border-navy-deep">{{ old('misi', $settings['misi'] ?? '') }}</textarea>
                    <p class="font-body text-body-sm text-on-surface-variant">Satu butir misi per baris dengan format <code class="font-mono">Judul|Deskripsi</code>.</p>
                    @error('misi') <p class="font-body text-body-sm text-red-700">{{ $message }}</p> @enderror
                </div>
            </section>

            {{-- Kontak & Media Sosial --}}
            <section class="bg-surface border border-outline-variant rounded-panel p-5 flex flex-col gap-4">
                <h2 class="font-headline text-title-lg text-navy-deep">Kontak &amp; Media Sosial</h2>

                <div class="flex flex-col gap-1.5">
                    <label for="address" class="font-label text-label-md text-navy-deep">Alamat <span class="text-red-600">*</span></label>
                    <textarea id="address" name="address" rows="2" required maxlength="500"
                        class="w-full px-3.5 py-2.5 rounded-button border {{ $errors->has('address') ? 'border-red-500' : 'border-outline-variant' }} bg-surface text-body-md focus:outline-none focus:border-navy-deep">{{ old('address', $settings['address'] ?? '') }}</textarea>
                    @error('address') <p class="font-body text-body-sm text-red-700">{{ $message }}</p> @enderror
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="flex flex-col gap-1.5">
                        <label for="email" class="font-label text-label-md text-navy-deep">Email <span class="text-red-600">*</span></label>
                        <input id="email" name="email" type="email" value="{{ old('email', $settings['email'] ?? '') }}" required maxlength="255"
                            class="w-full px-3.5 py-2.5 rounded-button border {{ $errors->has('email') ? 'border-red-500' : 'border-outline-variant' }} bg-surface text-body-md focus:outline-none focus:border-navy-deep">
                        @error('email') <p class="font-body text-body-sm text-red-700">{{ $message }}</p> @enderror
                    </div>

                    <div class="flex flex-col gap-1.5">
                        <label for="phone" class="font-label text-label-md text-navy-deep">Telepon <span class="text-red-600">*</span></label>
                        <input id="phone" name="phone" type="text" value="{{ old('phone', $settings['phone'] ?? '') }}" required maxlength="30"
                            class="w-full px-3.5 py-2.5 rounded-button border {{ $errors->has('phone') ? 'border-red-500' : 'border-outline-variant' }} bg-surface text-body-md focus:outline-none focus:border-navy-deep">
                        @error('phone') <p class="font-body text-body-sm text-red-700">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    @foreach (['social_facebook' => 'Facebook', 'social_instagram' => 'Instagram', 'social_youtube' => 'YouTube', 'social_twitter' => 'X / Twitter'] as $key => $label)
                        <div class="flex flex-col gap-1.5">
                            <label for="{{ $key }}" class="font-label text-label-md text-navy-deep">{{ $label }}</label>
                            <input id="{{ $key }}" name="{{ $key }}" type="url" value="{{ old($key, $settings[$key] ?? '') }}" maxlength="255" placeholder="https://..."
                                class="w-full px-3.5 py-2.5 rounded-button border {{ $errors->has($key) ? 'border-red-500' : 'border-outline-variant' }} bg-surface text-body-md focus:outline-none focus:border-navy-deep">
                            @error($key) <p class="font-body text-body-sm text-red-700">{{ $message }}</p> @enderror
                        </div>
                    @endforeach
                </div>
            </section>

            <div>
                <button type="submit" class="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-button bg-navy-deep text-on-navy-deep font-label text-label-lg hover:bg-navy-royal transition-colors duration-[120ms]">
                    <span class="material-symbols-outlined text-[18px]" aria-hidden="true">save</span>
                    Simpan Pengaturan
                </button>
            </div>
        </form>
    </div>
</x-layouts.admin>
