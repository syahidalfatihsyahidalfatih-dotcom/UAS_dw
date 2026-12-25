<x-layouts.admin :title="$title">
    <div class="flex flex-col gap-5">
        <div>
            <h1 class="font-headline text-headline-md text-navy-deep">Tambah Pelatihan Bahari</h1>
            <p class="font-body text-body-md text-on-surface-variant mt-1">Isi data program pelatihan baru.</p>
        </div>

        @include('admin.maritime-courses._form', ['course' => $course])
    </div>
</x-layouts.admin>
