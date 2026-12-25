<x-layouts.admin :title="$title">
    <div class="flex flex-col gap-5">
        <div>
            <h1 class="font-headline text-headline-md text-navy-deep">Tambah Program Studi</h1>
            <p class="font-body text-body-md text-on-surface-variant mt-1">Isi data program studi baru.</p>
        </div>

        @include('admin.study-programs._form', ['program' => $program])
    </div>
</x-layouts.admin>
