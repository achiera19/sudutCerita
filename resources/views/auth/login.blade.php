@extends('layouts.auth')

@section('title', 'Masuk – SudutCerita')

@section('content')
<div class="min-h-screen flex flex-col">
    {{-- Floating Pill Navigation --}}
    <header class="max-w-7xl w-full mx-auto px-6 pt-6">
        <div class="bg-[#FAF6EE] border border-[#E5D3AF] rounded-full px-6 py-3 flex items-center justify-between shadow-sm">
            <a href="{{ route('home') }}" class="flex items-center gap-3">
                <img src="{{ asset('images/sudutcerita-logo.jpg') }}" alt="SudutCerita" class="w-11 h-11 rounded-xl object-cover border border-[#E5D3AF]">
                <span class="text-lg font-bold tracking-tight text-[#790D16]">SudutCerita</span>
            </a>
            <div class="flex items-center gap-4 text-sm font-semibold">
                <a href="{{ route('login') }}" class="px-5 py-2.5 rounded-full bg-[#790D16] text-white">Login</a>
                <a href="{{ route('register') }}" class="text-[#790D16] hover:opacity-75 transition">Register</a>
            </div>
        </div>
    </header>

    {{-- Split Auth Content --}}
    <main class="flex-1 max-w-7xl w-full mx-auto px-6 py-10 grid lg:grid-cols-2 gap-12 items-center">
        {{-- Left: Brand Story --}}
        <div class="hidden lg:flex flex-col space-y-6">
            <span class="text-xs font-bold tracking-[0.18em] uppercase text-[#790D16]">RUANG CERITA · TEMAN BELAJAR</span>
            <h1 class="text-4xl xl:text-5xl font-bold leading-tight text-[#2A1E1B]">
                Cerita kamu punya<br>tempat di sini.
            </h1>
            <p class="text-base text-[#6F635B] max-w-md leading-relaxed">
                Tidak harus tahu harus mulai dari mana. Cukup tulis apa yang kamu rasakan, dan biarkan Guru BK mendampingimu.
            </p>
            <div class="bg-[#E5D3AF]/50 border border-[#E5D3AF] rounded-3xl p-8 flex flex-col items-center text-center max-w-md">
                <img src="{{ asset('images/sudutcerita-logo.jpg') }}" alt="SudutCerita Logo" class="w-44 h-44 rounded-3xl object-cover shadow-sm border border-[#E5D3AF]">
                <p class="mt-5 font-semibold text-[#2A1E1B]">Setiap cerita layak didengar.</p>
                <span class="mt-2 inline-block px-4 py-1.5 rounded-full bg-[#AEC4D4]/50 text-xs font-semibold text-[#2A1E1B]">
                    Didengar · Dipahami · Didampingi
                </span>
            </div>
        </div>

        {{-- Right: Login Card --}}
        <div class="bg-[#FAF6EE] border border-[#E5D3AF] rounded-3xl p-8 sm:p-10 shadow-sm max-w-xl w-full mx-auto">
            <a href="{{ route('home') }}" class="inline-flex items-center gap-1.5 text-xs font-medium text-[#6F635B] hover:text-[#790D16] mb-6">
                ← Kembali ke beranda
            </a>

            <div class="mb-6">
                <h2 class="text-2xl font-bold text-[#2A1E1B]">Senang kamu kembali.</h2>
                <p class="text-sm text-[#6F635B] mt-1">Masuk menggunakan NIS, NIP, atau email akun Anda.</p>
            </div>

            @if (session('status'))
                <div class="mb-5 p-4 rounded-2xl bg-[#AEC4D4]/30 border border-[#AEC4D4] text-sm font-medium text-[#2A1E1B]">
                    {{ session('status') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="mb-5 p-4 rounded-2xl bg-[#790D16]/10 border border-[#790D16]/30 text-sm text-[#790D16] space-y-1">
                    @foreach ($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <form method="POST" action="{{ route('login.process') }}" class="space-y-5">
                @csrf

                {{-- Email / NIS / NIP (no "Identifier" label) --}}
                <div>
                    <label for="identifier" class="block text-sm font-semibold text-[#2A1E1B] mb-2">
                        Email / NIS / NIP
                    </label>
                    <input
                        id="identifier"
                        name="identifier"
                        type="text"
                        value="{{ old('identifier') }}"
                        required
                        autofocus
                        placeholder="Masukkan NIS, NIP, atau email"
                        class="w-full px-4 py-3 rounded-xl bg-white border border-[#E5D3AF] text-sm text-[#2A1E1B] focus:outline-none focus:ring-2 focus:ring-[#790D16]"
                    >
                </div>

                {{-- Password with show/hide toggle --}}
                <div>
                    <label for="password" class="block text-sm font-semibold text-[#2A1E1B] mb-2">
                        Kata Sandi
                    </label>
                    <div class="relative">
                        <input
                            id="login_password"
                            name="password"
                            type="password"
                            required
                            placeholder="Masukkan kata sandi"
                            class="w-full px-4 py-3 pr-20 rounded-xl bg-white border border-[#E5D3AF] text-sm text-[#2A1E1B] focus:outline-none focus:ring-2 focus:ring-[#790D16]"
                        >
                        <button type="button"
                                onclick="togglePassword('login_password', this)"
                                class="absolute right-3.5 top-1/2 -translate-y-1/2 text-xs font-semibold text-[#6F635B] hover:text-[#790D16] cursor-pointer select-none">
                            Lihat
                        </button>
                    </div>
                </div>

                <div class="flex items-center justify-between text-sm">
                    <label class="inline-flex items-center gap-2 text-[#6F635B] cursor-pointer">
                        <input type="checkbox" name="remember" class="rounded border-[#E5D3AF] text-[#790D16] focus:ring-[#790D16]">
                        <span>Ingat saya</span>
                    </label>
                </div>

                <button type="submit"
                        class="w-full py-3.5 px-6 rounded-xl bg-[#790D16] hover:bg-[#5E0A11] text-white font-semibold text-sm flex items-center justify-between transition cursor-pointer">
                    <span>Masuk ke SudutCerita</span>
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 19.5l15-15m0 0H8.25m11.25 0v11.25"/></svg>
                </button>
            </form>

            <div class="mt-6 pt-6 border-t border-[#E5D3AF] space-y-2 text-sm text-[#6F635B]">
                <p>
                    Belum punya akun siswa?
                    <a href="{{ route('register') }}" class="font-semibold text-[#790D16] hover:underline">Daftar sebagai siswa →</a>
                </p>
                <p>
                    Guru / Konselor BK baru?
                    <a href="{{ route('register.teacher') }}" class="font-semibold text-[#790D16] hover:underline">Daftar sebagai guru (dengan token) →</a>
                </p>
            </div>
        </div>
    </main>
</div>

<script>
function togglePassword(inputId, btn) {
    const input = document.getElementById(inputId);
    if (input.type === 'password') {
        input.type = 'text';
        btn.textContent = 'Sembunyikan';
    } else {
        input.type = 'password';
        btn.textContent = 'Lihat';
    }
}
</script>
@endsection
