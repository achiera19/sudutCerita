@extends('layouts.auth')

@section('title', 'SudutCerita – Ruang Cerita · Teman Belajar')

@section('content')
<div class="min-h-screen flex flex-col bg-[#F5EFE1]">
    {{-- Floating Pill Navigation --}}
    <header class="max-w-7xl w-full mx-auto px-6 pt-6">
        <nav class="bg-[#FAF6EE] border border-[#E5D3AF] rounded-full px-6 py-3 flex items-center justify-between shadow-sm">
            <a href="{{ route('home') }}" class="flex items-center gap-3">
                <img src="{{ asset('images/sudutcerita-logo.jpg') }}" alt="SudutCerita" class="w-11 h-11 rounded-xl object-cover border border-[#E5D3AF]">
                <span class="text-lg font-bold tracking-tight text-[#790D16]">SudutCerita</span>
            </a>
            <div class="hidden md:flex items-center gap-8 text-sm font-medium text-[#790D16]">
                <a href="#tentang" class="hover:opacity-75 transition">Tentang</a>
                <a href="#fitur" class="hover:opacity-75 transition">Fitur</a>
                <a href="#cara-kerja" class="hover:opacity-75 transition">Cara kerja</a>
            </div>
            <div class="flex items-center gap-4 text-sm font-semibold">
                <a href="{{ route('login') }}" class="text-[#790D16] hover:opacity-75 transition">Login</a>
                <a href="{{ route('register') }}" class="px-5 py-2.5 rounded-full bg-[#790D16] hover:bg-[#5E0A11] text-white transition">Register</a>
            </div>
        </nav>
    </header>

    {{-- Hero Section --}}
    <section id="tentang" class="max-w-7xl w-full mx-auto px-6 py-14 lg:py-20 grid lg:grid-cols-2 gap-12 items-center">
        <div class="space-y-6">
            <span class="text-xs font-bold tracking-[0.18em] uppercase text-[#790D16]">RUANG CERITA · TEMAN BELAJAR</span>
            <h1 class="text-4xl sm:text-5xl font-bold leading-tight text-[#790D16]">
                Setiap cerita<br>layak didengar.
            </h1>
            <p class="text-base text-[#6F635B] max-w-lg leading-relaxed">
                Tentang sekolah, pertemanan, atau hal yang sulit kamu ungkapkan. Temukan ruang untuk bercerita dan bertumbuh bersama guru BK yang peduli.
            </p>
            <div class="flex flex-wrap items-center gap-5">
                <a href="{{ route('register') }}"
                   class="px-6 py-3.5 rounded-full bg-[#790D16] hover:bg-[#5E0A11] text-white font-semibold text-sm inline-flex items-center gap-3 transition">
                    <span>Mulai cerita kamu</span>
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 19.5l15-15m0 0H8.25m11.25 0v11.25"/></svg>
                </a>
                <a href="#cara-kerja" class="text-sm font-semibold text-[#790D16] hover:opacity-75 transition inline-flex items-center gap-1.5">
                    <span>Kenali SudutCerita</span>
                    <span>↓</span>
                </a>
            </div>
            <p class="text-xs text-[#6F635B] flex items-center gap-1.5">
                <svg class="w-3.5 h-3.5 text-[#790D16]" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z"/></svg>
                <span>Belum siap? Kamu bisa bercerita secara anonim.</span>
            </p>
        </div>

        <div class="bg-[#FAF6EE] border border-[#E5D3AF] rounded-3xl overflow-hidden shadow-sm">
            <div class="p-8 sm:p-10 flex flex-col items-center text-cent er">
                <span class="text-xs font-bold tracking-[0.16em] uppercase text-[#790D16]">DI SINI, KAMU TIDAK SENDIRI</span>
                <img src="{{ asset('images/sudutcerita-logo.jpg') }}" alt="SudutCerita Logo" class="w-60 h-60 my-6 rounded-3xl object-cover">
                <p class="text-lg italic font-semibold text-[#790D16]">Ruang kecil untuk cerita besarmu.</p>
            </div>
            <div class="bg-[#E5D3AF] py-3.5 px-6 text-center text-xs font-semibold text-[#790D16]">
                Didengar. · Dipahami. · Didampingi.
            </div>
        </div>
    </section>

    {{-- Feature Cards Section (3 cards) --}}
    <section id="fitur" class="max-w-7xl w-full mx-auto px-6 py-12">
        <div class="mb-8 text-center">
            <span class="text-xs font-bold tracking-[0.18em] uppercase text-[#790D16]">MENGAPA SUDUTCERITA</span>
            <h2 class="text-3xl font-bold text-[#790D16] mt-2">Platform yang peduli padamu.</h2>
            <p class="text-sm text-[#6F635B] mt-2 max-w-lg mx-auto">Dirancang khusus untuk siswa, guru rayon, guru umum, dan konselor di lingkungan sekolah.</p>
        </div>

        <div class="grid md:grid-cols-3 gap-6">
            {{-- Card 1: Aman & Anonim --}}
            <div class="bg-[#FAF6EE] border border-[#E5D3AF] rounded-3xl p-7 space-y-4 hover:shadow-md transition">
                <div class="w-12 h-12 rounded-2xl bg-[#790D16]/10 flex items-center justify-center">
                    <svg class="w-6 h-6 text-[#790D16]" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6 11.955 11.955 0 01.75 12.75c0 5.385 3.598 9.952 8.598 11.286m5.054 0A11.955 11.955 0 0023.25 12.75c0-3.49-1.498-6.634-3.9-8.835"/>
                    </svg>
                </div>
                <h3 class="text-lg font-bold text-[#2A1E1B]">Aman & Anonim</h3>
                <p class="text-sm text-[#6F635B] leading-relaxed">Cerita kamu terlindungi. Pilih mode anonim jika belum siap mengungkap identitasmu. Hanya konselor yang mendampingimu.</p>
                <span class="inline-block px-3 py-1 rounded-full bg-[#AEC4D4]/40 text-xs font-semibold text-[#2A1E1B]">Privasi Terjaga</span>
            </div>

            {{-- Card 2: Respons Cepat --}}
            <div class="bg-[#FAF6EE] border border-[#E5D3AF] rounded-3xl p-7 space-y-4 hover:shadow-md transition">
                <div class="w-12 h-12 rounded-2xl bg-[#790D16]/10 flex items-center justify-center">
                    <svg class="w-6 h-6 text-[#790D16]" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8.625 12a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0H8.25m4.125 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0H12m4.125 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0h-.375M21 12c0 4.556-4.03 8.25-9 8.25a9.764 9.764 0 01-2.555-.337A5.972 5.972 0 015.41 20.97a5.969 5.969 0 01-.474-.065 4.48 4.48 0 00.978-2.025c.09-.457-.133-.901-.467-1.226C3.93 16.178 3 14.189 3 12c0-4.556 4.03-8.25 9-8.25s9 3.694 9 8.25z"/>
                    </svg>
                </div>
                <h3 class="text-lg font-bold text-[#2A1E1B]">Respons Langsung Guru BK</h3>
                <p class="text-sm text-[#6F635B] leading-relaxed">Setiap aduan langsung diterima konselor. Kamu akan mendapat balasan dan tindak lanjut nyata — bukan sekadar formulir.</p>
                <span class="inline-block px-3 py-1 rounded-full bg-[#AEC4D4]/40 text-xs font-semibold text-[#2A1E1B]">Didampingi Ahli</span>
            </div>

            {{-- Card 3: Jadwal Konseling --}}
            <div class="bg-[#FAF6EE] border border-[#E5D3AF] rounded-3xl p-7 space-y-4 hover:shadow-md transition">
                <div class="w-12 h-12 rounded-2xl bg-[#790D16]/10 flex items-center justify-center">
                    <svg class="w-6 h-6 text-[#790D16]" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5"/>
                    </svg>
                </div>
                <h3 class="text-lg font-bold text-[#2A1E1B]">Jadwal Konseling Fleksibel</h3>
                <p class="text-sm text-[#6F635B] leading-relaxed">Ajukan sesi konseling tatap muka atau daring sesuai kebutuhanmu. Pantau status dan tindak lanjut langsung dari dashboard.</p>
                <span class="inline-block px-3 py-1 rounded-full bg-[#AEC4D4]/40 text-xs font-semibold text-[#2A1E1B]">Online & Offline</span>
            </div>
        </div>
    </section>

    {{-- How It Works --}}
    <section id="cara-kerja" class="max-w-7xl w-full mx-auto px-6 py-12">
        <div class="grid md:grid-cols-2 gap-6 items-end mb-10">
            <div>
                <span class="text-xs font-bold tracking-[0.18em] uppercase text-[#790D16]">CARA KERJA</span>
                <h2 class="text-3xl font-bold text-[#790D16] mt-2">Langkah kecil,<br>awal yang berarti.</h2>
            </div>
            <p class="text-sm text-[#6F635B]">Tidak perlu menunggu semuanya terasa berat.<br>Kamu boleh mulai kapan pun kamu siap.</p>
        </div>

        <div class="grid md:grid-cols-3 gap-6">
            <div class="bg-[#FAF6EE] border border-[#E5D3AF] rounded-3xl p-7 space-y-3">
                <span class="text-3xl font-bold text-[#790D16]">01</span>
                <h3 class="text-lg font-bold text-[#2A1E1B]">Daftar & kenali ruangmu</h3>
                <p class="text-sm text-[#6F635B]">Buat akun sesuai peranmu dan lengkapi profil untuk mulai terhubung dengan sekolah.</p>
            </div>
            <div class="bg-[#FAF6EE] border border-[#E5D3AF] rounded-3xl p-7 space-y-3">
                <span class="text-3xl font-bold text-[#790D16]">02</span>
                <h3 class="text-lg font-bold text-[#2A1E1B]">Pilih cara bercerita</h3>
                <p class="text-sm text-[#6F635B]">Tulis cerita atau ajukan sesi konseling. Kamu yang menentukan langkah pertama.</p>
            </div>
            <div class="bg-[#FAF6EE] border border-[#E5D3AF] rounded-3xl p-7 space-y-3">
                <span class="text-3xl font-bold text-[#790D16]">03</span>
                <h3 class="text-lg font-bold text-[#2A1E1B]">Temukan dukungan</h3>
                <p class="text-sm text-[#6F635B]">Baca tanggapan guru BK, jalani sesi, dan lanjutkan prosesmu selangkah demi selangkah.</p>
            </div>
        </div>
    </section>

    {{-- CTA Banner (matches Figma #E5D3AF warm card) --}}
    <section class="max-w-7xl w-full mx-auto px-6 pb-16">
        <div class="bg-[#E5D3AF] rounded-3xl px-8 sm:px-12 py-10 flex flex-col md:flex-row items-start md:items-center justify-between gap-6">
            <div class="space-y-2">
                <span class="text-xs font-bold tracking-[0.16em] uppercase text-[#790D16]">UNTUK KAMU, YANG SEDANG BERPROSES</span>
                <h3 class="text-2xl sm:text-3xl font-bold text-[#790D16]">Tidak harus punya<br>semua jawabannya.</h3>
                <p class="text-sm text-[#6F635B]">Satu cerita bisa jadi awal untuk merasa lebih lega.</p>
            </div>
            <div class="flex flex-col items-start md:items-end gap-2.5 shrink-0">
                <a href="{{ route('register') }}"
                   class="px-6 py-3.5 rounded-full bg-[#790D16] hover:bg-[#5E0A11] text-white font-semibold text-sm inline-flex items-center gap-3 transition">
                    <span>Register sekarang</span>
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 19.5l15-15m0 0H8.25m11.25 0v11.25"/></svg>
                </a>
                <p class="text-xs text-[#6F635B]">
                    Sudah punya akun? <a href="{{ route('login') }}" class="font-semibold text-[#790D16] hover:underline">Login →</a>
                </p>
            </div>
        </div>
    </section>

    {{-- Full-bleed Crimson Footer (100% Figma match) --}}
    <footer class="mt-auto bg-[#790D16] text-white">
        <div class="max-w-7xl mx-auto px-6 py-12 grid md:grid-cols-4 gap-8">
            {{-- Brand --}}
            <div class="md:col-span-2 space-y-3">
                <a href="{{ route('home') }}" class="flex items-center gap-3">
                    <img src="{{ asset('images/sudutcerita-logo.jpg') }}" alt="SudutCerita" class="w-10 h-10 rounded-xl object-cover bg-white">
                    <span class="font-bold text-lg text-white">SudutCerita</span>
                </a>
                <p class="text-sm font-semibold text-white/95">Ruang cerita. Teman belajar.</p>
                <p class="text-xs text-white/75 leading-relaxed max-w-sm">
                    Mendekatkan siswa dan guru BK. Mendampingi setiap cerita, satu langkah pada satu waktu.
                </p>
            </div>

            {{-- Jelajahi --}}
            <div class="space-y-3">
                <h4 class="text-xs font-bold tracking-widest uppercase text-white/70">Jelajahi</h4>
                <ul class="space-y-2 text-xs text-white/90">
                    <li><a href="#tentang" class="hover:underline">Tentang SudutCerita</a></li>
                    <li><a href="#fitur" class="hover:underline">Fitur</a></li>
                    <li><a href="#cara-kerja" class="hover:underline">Cara kerja</a></li>
                </ul>
            </div>

            {{-- Akun --}}
            <div class="space-y-3">
                <h4 class="text-xs font-bold tracking-widest uppercase text-white/70">Akun</h4>
                <ul class="space-y-2 text-xs text-white/90">
                    <li><a href="{{ route('login') }}" class="hover:underline">Login</a></li>
                    <li><a href="{{ route('register') }}" class="hover:underline">Register Siswa</a></li>
                    <li><a href="{{ route('register.teacher') }}" class="hover:underline">Register Guru</a></li>
                </ul>
            </div>
        </div>

        <div class="max-w-7xl mx-auto px-6 pb-8 pt-6 border-t border-white/20 space-y-4">
            <p class="text-xs text-white/75 leading-relaxed">
                SudutCerita adalah ruang pendampingan sekolah, bukan layanan darurat.<br>
                Jika kamu merasa tidak aman, segera hubungi orang dewasa tepercaya atau layanan darurat setempat.
            </p>
            <div class="flex flex-wrap items-center justify-between gap-2 text-xs text-white/70">
                <span>© {{ date('Y') }} SudutCerita. Setiap cerita berarti.</span>
                <span>Dibangun untuk tumbuh bersama.</span>
            </div>
        </div>
    </footer>
</div>
@endsection
