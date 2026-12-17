<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk Admin — Palpod</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">
    <link rel="icon" type="image/png" href="{{ asset('images/logo/logo_palpod2.png') }}">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-screen items-center justify-center bg-[#141218] px-4 py-10 font-['Roboto',sans-serif] text-[#e6e0e9] antialiased">

    <div class="w-full max-w-[420px]">
        <div class="mb-6 flex flex-col items-center text-center">
            <a href="{{ route('home') }}">
                <img src="{{ asset('images/logo/logo_palpod.png') }}" alt="Logo Palpod" class="h-12 w-auto">
            </a>
            <h1 class="mt-4 text-2xl font-medium text-white">Dashboard Admin Palpod</h1>
            <p class="mt-1 text-xs text-[#cac4d0]">Masuk menggunakan akun tim resmi Anda</p>
        </div>

        <div class="rounded-[28px] border border-[#36343b] bg-[#0f0d13] p-6 shadow-2xl sm:p-8">
            @if ($errors->any())
                <div role="alert" class="mb-5 rounded-2xl border border-rose-500/35 bg-rose-500/10 px-4 py-3 text-xs text-rose-200">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('admin.login.store') }}" class="space-y-4">
                @csrf

                <div>
                    <label for="email" class="mb-1.5 block text-xs font-medium text-[#cac4d0]">Alamat Email</label>
                    <input id="email"
                           name="email"
                           type="email"
                           value="{{ old('email') }}"
                           required
                           autofocus
                           autocomplete="username"
                           placeholder="nama@palpod.id"
                           class="h-12 w-full rounded-2xl border border-[#36343b] bg-[#211f26] px-4 text-sm text-[#e6e0e9] placeholder:text-[#938f99] focus:border-[#d0bcff] focus:outline-none">
                </div>

                <div>
                    <label for="password" class="mb-1.5 block text-xs font-medium text-[#cac4d0]">Kata Sandi</label>
                    <input id="password"
                           name="password"
                           type="password"
                           required
                           autocomplete="current-password"
                           placeholder="••••••••"
                           class="h-12 w-full rounded-2xl border border-[#36343b] bg-[#211f26] px-4 text-sm text-[#e6e0e9] placeholder:text-[#938f99] focus:border-[#d0bcff] focus:outline-none">
                </div>

                <div class="flex items-center justify-between pt-1">
                    <label for="remember" class="inline-flex cursor-pointer items-center gap-2 text-xs text-[#cac4d0]">
                        <input id="remember"
                               name="remember"
                               type="checkbox"
                               value="1"
                               {{ old('remember') ? 'checked' : '' }}
                               class="h-4 w-4 rounded border-[#36343b] bg-[#211f26] accent-[#d0bcff]">
                        <span>Ingat sesi saya</span>
                    </label>
                </div>

                <button type="submit"
                        class="mt-2 flex h-12 w-full items-center justify-center rounded-full bg-[#d0bcff] px-6 text-sm font-semibold text-[#381e72] transition-colors hover:bg-[#dccdff]">
                    Masuk ke Dashboard
                </button>
            </form>
        </div>

        <p class="mt-6 text-center text-xs text-[#938f99]">
            <a href="{{ route('home') }}" class="text-[#cac4d0] transition-colors hover:text-[#d0bcff]">
                &larr; Kembali ke Website Utama Palpod
            </a>
        </p>
    </div>

</body>
</html>
