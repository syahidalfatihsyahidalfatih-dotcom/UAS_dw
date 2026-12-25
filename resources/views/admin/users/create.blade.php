<x-layouts.admin :title="$title">
    <div class="flex flex-col gap-5">
        <div>
            <h1 class="font-headline text-headline-md text-navy-deep">Tambah Pengguna</h1>
            <p class="font-body text-body-md text-on-surface-variant mt-1">Buat akun staf admin atau editor baru.</p>
        </div>

        @include('admin.users._form', ['user' => $user])
    </div>
</x-layouts.admin>
