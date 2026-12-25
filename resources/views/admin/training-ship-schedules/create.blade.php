<x-layouts.admin :title="$title">
    <div class="flex flex-col gap-5">
        <div>
            <h1 class="font-headline text-headline-md text-navy-deep">Tambah Jadwal Kapal Latih</h1>
            <p class="font-body text-body-md text-on-surface-variant mt-1">Isi data jadwal keberangkatan kapal latih baru.</p>
        </div>

        @include('admin.training-ship-schedules._form', ['schedule' => $schedule, 'courses' => $courses])
    </div>
</x-layouts.admin>
