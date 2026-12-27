<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#081A33">
    <meta name="robots" content="noindex, nofollow">

    <title>Masuk Panel Admin — STB Cakrawala</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-surface font-sans text-slate-900 antialiased">
    <main class="flex min-h-screen flex-col lg:flex-row">
        {{-- Panel brand --}}
        <section class="relative isolate overflow-hidden bg-gradient-to-br from-navy-950 via-navy-900 to-navy-800 px-6 py-8 text-white sm:px-8 lg:flex lg:w-1/2 lg:flex-col lg:justify-between lg:px-14 lg:py-12">
            <div class="pointer-events-none absolute -right-24 -top-24 -z-10 h-72 w-72 rounded-full bg-gold-500/15 blur-2xl" aria-hidden="true"></div>
            <div class="pointer-events-none absolute -bottom-28 -left-20 -z-10 h-80 w-80 rounded-full bg-navy-700/60 blur-2xl" aria-hidden="true"></div>

            <a href="{{ route('home') }}" class="inline-flex items-center gap-3 rounded-xl focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-gold-400 focus-visible:ring-offset-2 focus-visible:ring-offset-navy-950">
                <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-gold-500 text-navy-950" aria-hidden="true">
                    <x-icon name="academic-cap" class="h-6 w-6" />
                </span>
                <span>
                    <span class="block text-base font-extrabold tracking-tight text-white">STB Cakrawala</span>
                    <span class="block text-xs font-medium text-slate-300">Sekolah Tinggi Bisnis Cakrawala</span>
                </span>
            </a>

            <div class="mt-10 lg:mt-0">
                <p class="inline-flex items-center gap-2 rounded-full border border-gold-400/40 bg-gold-500/10 px-3.5 py-1.5 text-xs font-bold uppercase tracking-[0.16em] text-gold-400">
                    Panel Admin
                </p>
                <h1 class="mt-4 text-2xl font-extrabold leading-tight tracking-tight text-white sm:text-3xl lg:text-4xl">
                    Kelola Konten STB Cakrawala
                </h1>
                <p class="mt-3 max-w-md text-sm leading-relaxed text-slate-300 lg:text-base">
                    Perbarui berita, pengumuman, program studi, fasilitas, serta data startup dan produk Inkubator Bisnis Mahasiswa dari satu tempat.
                </p>

                <ul class="mt-6 hidden space-y-3 text-sm text-slate-200 lg:block">
                    <li class="flex items-center gap-2.5">
                        <x-icon name="check-circle" class="h-5 w-5 text-gold-400" />
                        Kelola berita dan pengumuman kampus
                    </li>
                    <li class="flex items-center gap-2.5">
                        <x-icon name="check-circle" class="h-5 w-5 text-gold-400" />
                        Atur startup dan produk unggulannya
                    </li>
                    <li class="flex items-center gap-2.5">
                        <x-icon name="check-circle" class="h-5 w-5 text-gold-400" />
                        Manajemen pengguna khusus admin
                    </li>
                </ul>
            </div>

            <p class="mt-10 hidden text-xs text-slate-400 lg:block">&copy; {{ date('Y') }} Sekolah Tinggi Bisnis Cakrawala</p>
        </section>

        {{-- Panel form --}}
        <section class="flex flex-1 items-center justify-center px-4 py-10 sm:px-6 lg:w-1/2 lg:px-12">
            <div class="w-full max-w-md">
                <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-card sm:p-8">
                    <h2 class="text-xl font-extrabold tracking-tight text-navy-900 sm:text-2xl">Masuk ke Panel Admin</h2>
                    <p class="mt-1.5 text-sm text-slate-600">Gunakan email dan password akun admin atau editor Anda.</p>

                    @if (session('success'))
                        <div role="status" class="mt-5 flex items-start gap-2.5 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-800">
                            <x-icon name="check-circle" class="mt-0.5 h-5 w-5 shrink-0 text-emerald-600" />
                            <p class="min-w-0">{{ session('success') }}</p>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('login.store') }}" class="mt-6 space-y-5">
                        @csrf

                        <div>
                            <label for="email" class="mb-1.5 block text-sm font-semibold text-navy-900">Email</label>
                            <input id="email"
                                   name="email"
                                   type="email"
                                   value="{{ old('email') }}"
                                   required
                                   autofocus
                                   autocomplete="username"
                                   placeholder="nama@stbcakrawala.ac.id"
                                   class="block min-h-11 w-full rounded-xl border bg-white px-3.5 py-2.5 text-sm text-slate-900 shadow-sm placeholder:text-slate-400 focus:outline-none focus:ring-2 {{ $errors->has('email') ? 'border-rose-400 focus:border-rose-500 focus:ring-rose-500/20' : 'border-slate-300 focus:border-navy-700 focus:ring-navy-700/20' }}"
                                   @error('email') aria-invalid="true" aria-describedby="email-error" @enderror>
                            @error('email')
                                <p id="email-error" class="mt-1.5 text-sm font-medium text-rose-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="password" class="mb-1.5 block text-sm font-semibold text-navy-900">Password</label>
                            <input id="password"
                                   name="password"
                                   type="password"
                                   required
                                   autocomplete="current-password"
                                   placeholder="Masukkan password Anda"
                                   class="block min-h-11 w-full rounded-xl border bg-white px-3.5 py-2.5 text-sm text-slate-900 shadow-sm placeholder:text-slate-400 focus:outline-none focus:ring-2 {{ $errors->has('password') ? 'border-rose-400 focus:border-rose-500 focus:ring-rose-500/20' : 'border-slate-300 focus:border-navy-700 focus:ring-navy-700/20' }}"
                                   @error('password') aria-invalid="true" aria-describedby="password-error" @enderror>
                            @error('password')
                                <p id="password-error" class="mt-1.5 text-sm font-medium text-rose-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <label for="remember" class="flex min-h-11 cursor-pointer items-center gap-3 text-sm text-slate-700">
                            <input id="remember"
                                   name="remember"
                                   type="checkbox"
                                   value="1"
                                   @checked(old('remember'))
                                   class="h-4 w-4 rounded border-slate-300 text-navy-900 accent-navy-900 focus:ring-navy-700">
                            <span>Ingat saya di perangkat ini</span>
                        </label>

                        <button type="submit"
                                class="inline-flex min-h-11 w-full items-center justify-center gap-2 rounded-xl bg-gold-500 px-5 py-3 text-sm font-bold text-navy-950 shadow-sm transition-colors hover:bg-gold-400 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-navy-700 focus-visible:ring-offset-2">
                            Masuk
                            <x-icon name="arrow-right" class="h-4 w-4" />
                        </button>
                    </form>

                    <div class="mt-6 border-t border-slate-200 pt-5 text-center">
                        <a href="{{ route('home') }}"
                           class="inline-flex min-h-11 items-center justify-center gap-2 rounded-xl px-3 text-sm font-semibold text-navy-900 underline-offset-4 transition-colors hover:text-gold-600 hover:underline focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-navy-700">
                            <x-icon name="arrow-left" class="h-4 w-4" />
                            Kembali ke situs publik
                        </a>
                    </div>
                </div>
            </div>
        </section>
    </main>
</body>
</html>
