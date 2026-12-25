<x-layouts.admin :title="$title">
    <div class="flex flex-col gap-5">
        <div>
            <h1 class="font-headline text-headline-md text-navy-deep">Tambah Berita</h1>
            <p class="font-body text-body-md text-on-surface-variant mt-1">Isi data berita baru untuk portal Universitas Maritim Nusantara.</p>
        </div>

        @include('admin.posts._form', ['post' => $post])
    </div>
</x-layouts.admin>
