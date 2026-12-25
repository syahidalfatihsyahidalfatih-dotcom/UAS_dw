@props(['title' => 'Masuk Panel Admin — Universitas Maritim Nusantara'])

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title }}</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Red+Hat+Text:wght@600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Sans:wght@400;500;600&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200&display=block" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-navy-deep text-on-navy-deep font-body antialiased flex items-center justify-center px-4 py-10">
    <div class="w-full max-w-md">
        <div class="flex flex-col items-center gap-2 mb-6 text-center">
            <span class="material-symbols-outlined text-gold text-[40px]" aria-hidden="true">sailing</span>
            <p class="font-headline text-headline-sm text-on-navy-deep">Universitas Maritim Nusantara</p>
            <p class="font-body text-body-sm text-on-primary-container">Panel Admin &amp; Redaksi</p>
        </div>

        <div class="bg-surface text-on-surface rounded-panel p-6 md:p-8 shadow-lg border border-outline-variant">
            <h1 class="font-headline text-headline-md text-navy-deep">Masuk Panel Admin</h1>
            <p class="font-body text-body-sm text-on-surface-variant mt-1">Khusus staf dan redaksi yang memiliki akun.</p>

            @if (session('success'))
                <div class="mt-4 rounded-button border border-green-300 bg-green-50 text-green-900 px-3 py-2 font-body text-body-sm" role="status">
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div class="mt-4 rounded-button border border-red-300 bg-red-50 text-red-900 px-3 py-2 font-body text-body-sm" role="alert">
                    {{ session('error') }}
                </div>
            @endif

            <form method="POST" action="{{ route('admin.login.store') }}" class="mt-5 flex flex-col gap-4">
                @csrf

                <div class="flex flex-col gap-1.5">
                    <label for="email" class="font-label text-label-md text-navy-deep">Email</label>
                    <input
                        id="email"
                        name="email"
                        type="email"
                        value="{{ old('email') }}"
                        required
                        autocomplete="username"
                        autofocus
                        class="w-full px-3.5 py-2.5 rounded-button border {{ $errors->has('email') ? 'border-red-500' : 'border-outline-variant' }} bg-surface text-body-md focus:outline-none focus:border-navy-deep"
                    >
                    @error('email')
                        <p class="font-body text-body-sm text-red-700">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex flex-col gap-1.5">
                    <label for="password" class="font-label text-label-md text-navy-deep">Kata Sandi</label>
                    <input
                        id="password"
                        name="password"
                        type="password"
                        required
                        autocomplete="current-password"
                        class="w-full px-3.5 py-2.5 rounded-button border {{ $errors->has('password') ? 'border-red-500' : 'border-outline-variant' }} bg-surface text-body-md focus:outline-none focus:border-navy-deep"
                    >
                    @error('password')
                        <p class="font-body text-body-sm text-red-700">{{ $message }}</p>
                    @enderror
                </div>

                <label class="inline-flex items-center gap-2 font-body text-body-sm text-on-surface-variant">
                    <input type="checkbox" name="remember" value="1" class="rounded border-outline-variant" @checked(old('remember'))>
                    Ingat saya di perangkat ini
                </label>

                <button
                    type="submit"
                    class="w-full inline-flex items-center justify-center gap-2 rounded-button bg-navy-deep text-on-navy-deep px-4 py-3 font-label text-label-lg hover:bg-navy-royal transition-colors duration-[120ms]"
                >
                    <span class="material-symbols-outlined text-[18px]" aria-hidden="true">login</span>
                    Masuk
                </button>
            </form>
        </div>

        <p class="text-center mt-6">
            <a href="{{ route('home') }}" class="inline-flex items-center gap-1.5 font-label text-label-md text-on-primary-container hover:text-gold transition-colors duration-[120ms]">
                <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_back</span>
                Kembali ke situs publik
            </a>
        </p>
    </div>
</body>
</html>
