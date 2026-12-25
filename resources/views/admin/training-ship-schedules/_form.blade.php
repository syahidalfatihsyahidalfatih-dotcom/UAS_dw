@php
    $isEdit = $schedule->exists;
    $action = $isEdit ? route('admin.training-ship-schedules.update', $schedule) : route('admin.training-ship-schedules.store');
@endphp

<form method="POST" action="{{ $action }}" class="flex flex-col gap-5">
    @csrf
    @if ($isEdit)
        @method('PUT')
    @endif

    <div class="bg-surface border border-outline-variant rounded-panel p-5 max-w-3xl flex flex-col gap-4">
        <div class="flex flex-col gap-1.5">
            <label for="maritime_course_id" class="font-label text-label-md text-navy-deep">Pelatihan Bahari <span class="text-red-600">*</span></label>
            <select id="maritime_course_id" name="maritime_course_id" required
                class="w-full px-3.5 py-2.5 rounded-button border {{ $errors->has('maritime_course_id') ? 'border-red-500' : 'border-outline-variant' }} bg-surface text-body-md focus:outline-none focus:border-navy-deep">
                <option value="">-- Pilih Pelatihan --</option>
                @foreach ($courses as $course)
                    <option value="{{ $course->id }}" @selected((string) old('maritime_course_id', $schedule->maritime_course_id) === (string) $course->id)>
                        {{ $course->name }}
                    </option>
                @endforeach
            </select>
            @error('maritime_course_id') <p class="font-body text-body-sm text-red-700">{{ $message }}</p> @enderror
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div class="flex flex-col gap-1.5">
                <label for="ship_name" class="font-label text-label-md text-navy-deep">Nama Kapal Latih <span class="text-red-600">*</span></label>
                <input id="ship_name" name="ship_name" type="text" value="{{ old('ship_name', $schedule->ship_name) }}" required maxlength="255"
                    class="w-full px-3.5 py-2.5 rounded-button border {{ $errors->has('ship_name') ? 'border-red-500' : 'border-outline-variant' }} bg-surface text-body-md focus:outline-none focus:border-navy-deep">
                @error('ship_name') <p class="font-body text-body-sm text-red-700">{{ $message }}</p> @enderror
            </div>

            <div class="flex flex-col gap-1.5">
                <label for="departure_port" class="font-label text-label-md text-navy-deep">Pelabuhan Keberangkatan <span class="text-red-600">*</span></label>
                <input id="departure_port" name="departure_port" type="text" value="{{ old('departure_port', $schedule->departure_port) }}" required maxlength="255"
                    class="w-full px-3.5 py-2.5 rounded-button border {{ $errors->has('departure_port') ? 'border-red-500' : 'border-outline-variant' }} bg-surface text-body-md focus:outline-none focus:border-navy-deep">
                @error('departure_port') <p class="font-body text-body-sm text-red-700">{{ $message }}</p> @enderror
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div class="flex flex-col gap-1.5">
                <label for="start_date" class="font-label text-label-md text-navy-deep">Tanggal Mulai <span class="text-red-600">*</span></label>
                <input id="start_date" name="start_date" type="date" value="{{ old('start_date', $schedule->start_date?->format('Y-m-d')) }}" required
                    class="w-full px-3.5 py-2.5 rounded-button border {{ $errors->has('start_date') ? 'border-red-500' : 'border-outline-variant' }} bg-surface text-body-md focus:outline-none focus:border-navy-deep">
                @error('start_date') <p class="font-body text-body-sm text-red-700">{{ $message }}</p> @enderror
            </div>

            <div class="flex flex-col gap-1.5">
                <label for="end_date" class="font-label text-label-md text-navy-deep">Tanggal Selesai <span class="text-red-600">*</span></label>
                <input id="end_date" name="end_date" type="date" value="{{ old('end_date', $schedule->end_date?->format('Y-m-d')) }}" required
                    class="w-full px-3.5 py-2.5 rounded-button border {{ $errors->has('end_date') ? 'border-red-500' : 'border-outline-variant' }} bg-surface text-body-md focus:outline-none focus:border-navy-deep">
                <p class="font-body text-body-sm text-on-surface-variant">Tidak boleh lebih awal dari tanggal mulai.</p>
                @error('end_date') <p class="font-body text-body-sm text-red-700">{{ $message }}</p> @enderror
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div class="flex flex-col gap-1.5">
                <label for="capacity" class="font-label text-label-md text-navy-deep">Kapasitas (orang) <span class="text-red-600">*</span></label>
                <input id="capacity" name="capacity" type="number" min="1" step="1" value="{{ old('capacity', $schedule->capacity) }}" required
                    class="w-full px-3.5 py-2.5 rounded-button border {{ $errors->has('capacity') ? 'border-red-500' : 'border-outline-variant' }} bg-surface text-body-md focus:outline-none focus:border-navy-deep">
                @error('capacity') <p class="font-body text-body-sm text-red-700">{{ $message }}</p> @enderror
            </div>

            <div class="flex flex-col gap-1.5">
                <label for="status" class="font-label text-label-md text-navy-deep">Status <span class="text-red-600">*</span></label>
                <select id="status" name="status" required
                    class="w-full px-3.5 py-2.5 rounded-button border {{ $errors->has('status') ? 'border-red-500' : 'border-outline-variant' }} bg-surface text-body-md focus:outline-none focus:border-navy-deep">
                    @foreach (['dijadwalkan' => 'Dijadwalkan', 'berlangsung' => 'Berlangsung', 'selesai' => 'Selesai', 'dibatalkan' => 'Dibatalkan'] as $value => $label)
                        <option value="{{ $value }}" @selected(old('status', $schedule->status) === $value)>{{ $label }}</option>
                    @endforeach
                </select>
                @error('status') <p class="font-body text-body-sm text-red-700">{{ $message }}</p> @enderror
            </div>
        </div>

        <div class="flex flex-col gap-1.5">
            <label for="notes" class="font-label text-label-md text-navy-deep">Catatan</label>
            <textarea id="notes" name="notes" rows="4" maxlength="1000"
                class="w-full px-3.5 py-2.5 rounded-button border {{ $errors->has('notes') ? 'border-red-500' : 'border-outline-variant' }} bg-surface text-body-md focus:outline-none focus:border-navy-deep">{{ old('notes', $schedule->notes) }}</textarea>
            @error('notes') <p class="font-body text-body-sm text-red-700">{{ $message }}</p> @enderror
        </div>
    </div>

    <div class="flex flex-col sm:flex-row gap-3">
        <button type="submit" class="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-button bg-navy-deep text-on-navy-deep font-label text-label-lg hover:bg-navy-royal transition-colors duration-[120ms]">
            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">save</span>
            Simpan Jadwal
        </button>
        <a href="{{ route('admin.training-ship-schedules.index') }}" class="inline-flex items-center justify-center px-5 py-2.5 rounded-button border border-outline-variant bg-surface text-navy-deep font-label text-label-lg hover:bg-surface-container-low">Batal</a>
    </div>
</form>
