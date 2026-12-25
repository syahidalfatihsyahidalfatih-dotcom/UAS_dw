<x-layouts.admin :title="$title">
    <div class="flex flex-col gap-5">
        <div>
            <h1 class="font-headline text-headline-md text-navy-deep">Ubah Pengumuman</h1>
            <p class="font-body text-body-md text-on-surface-variant mt-1">Perbarui data pengumuman lalu simpan perubahan.</p>
        </div>

        @include('admin.announcements._form', ['announcement' => $announcement])
    </div>
</x-layouts.admin>
