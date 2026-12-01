@extends('layouts.auth')

@section('title', 'Daftar Guru / Konselor – SudutCerita')

@section('content')
<div class="min-h-screen flex flex-col">
    <header class="max-w-7xl w-full mx-auto px-6 pt-6">
        <div class="bg-[#FAF6EE] border border-[#E5D3AF] rounded-full px-6 py-3 flex items-center justify-between shadow-sm">
            <a href="{{ route('home') }}" class="flex items-center gap-3">
                <img src="{{ asset('images/sudutcerita-logo.jpg') }}" alt="SudutCerita" class="w-11 h-11 rounded-xl object-cover border border-[#E5D3AF]">
                <span class="text-lg font-bold tracking-tight text-[#790D16]">SudutCerita</span>
            </a>
            <div class="flex items-center gap-4 text-sm font-semibold">
                <a href="{{ route('login') }}" class="text-[#790D16] hover:opacity-75 transition">Login</a>
                <a href="{{ route('register') }}" class="px-5 py-2.5 rounded-full bg-[#790D16] hover:bg-[#5E0A11] text-white transition">Register</a>
            </div>
        </div>
    </header>

    <main class="flex-1 max-w-7xl w-full mx-auto px-6 py-10 grid lg:grid-cols-2 gap-12 items-start">
        {{-- Left: Brand Story & Logo --}}
        <div class="hidden lg:flex flex-col space-y-6 pt-8 sticky top-8">
            <span class="text-xs font-bold tracking-[0.18em] uppercase text-[#790D16]">PENDAFTARAN GURU & KONSELOR</span>
            <h1 class="text-4xl font-bold leading-tight text-[#2A1E1B]">
                Dampingi siswa<br>tumbuh lebih aman.
            </h1>
            <p class="text-base text-[#6F635B] max-w-md leading-relaxed">
                Bergabunglah sebagai Guru Pembimbing Rayon, Guru Umum, atau Guru BK untuk mendengarkan dan membimbing cerita siswa.
            </p>
            <div class="bg-[#E5D3AF]/50 border border-[#E5D3AF] rounded-3xl p-8 flex flex-col items-center text-center max-w-md">
                <img src="{{ asset('images/sudutcerita-logo.jpg') }}" alt="SudutCerita" class="w-40 h-40 rounded-3xl object-cover border border-[#E5D3AF]">
                <p class="mt-4 font-semibold text-[#2A1E1B]">Setiap cerita layak didengar.</p>
                <span class="mt-2 inline-block px-4 py-1.5 rounded-full bg-[#AEC4D4]/50 text-xs font-semibold text-[#2A1E1B]">
                    Didengar · Dipahami · Didampingi
                </span>
            </div>
        </div>

        {{-- Right: Teacher Registration Form --}}
        <div class="bg-[#FAF6EE] border border-[#E5D3AF] rounded-3xl p-8 sm:p-10 shadow-sm w-full">
            <div class="flex items-center justify-between mb-6">
                <a href="{{ route('login') }}" class="text-xs font-medium text-[#6F635B] hover:text-[#790D16]">← Kembali ke Login</a>
                <span class="px-3 py-1 rounded-full bg-[#AEC4D4]/50 text-xs font-semibold text-[#2A1E1B]">Memerlukan Token Registrasi</span>
            </div>

            <div class="mb-6">
                <h2 class="text-2xl font-bold text-[#2A1E1B]">Pendaftaran Guru & Konselor (BK)</h2>
                <p class="text-sm text-[#6F635B] mt-1">Guru Rayon, Guru Umum, dan Konselor memerlukan token dari Admin. Akun berstatus <strong>pending</strong> hingga disetujui.</p>
            </div>

            @if ($errors->any())
                <div class="mb-5 p-4 rounded-2xl bg-[#790D16]/10 border border-[#790D16]/30 text-sm text-[#790D16] space-y-1">
                    @foreach ($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <form method="POST" action="{{ route('register.teacher.process') }}" class="space-y-5">
                @csrf

                {{-- Role selection --}}
                <div>
                    <label for="role" class="block text-sm font-semibold text-[#2A1E1B] mb-1.5">Peran Guru</label>
                    <select id="role" name="role" required onchange="toggleRoleFields(this.value)"
                            class="w-full px-4 py-2.5 rounded-xl bg-white border border-[#E5D3AF] text-sm focus:outline-none focus:ring-2 focus:ring-[#790D16]">
                        <option value="rayon" @selected(old('role', 'rayon') === 'rayon')>Guru Pembimbing Rayon</option>
                        <option value="counselor" @selected(old('role') === 'counselor')>Guru BK / Konselor</option>
                        <option value="teacher" @selected(old('role') === 'teacher')>Guru Umum</option>
                    </select>
                </div>

                {{-- Token field (required for all teacher roles: rayon, counselor, guru umum) --}}
                <div id="token-field">
                    <label for="token" class="block text-sm font-semibold text-[#2A1E1B] mb-1.5">Token Registrasi <span class="text-[#790D16]">*</span></label>
                    <input id="token" name="token" type="text" value="{{ old('token') }}" required
                           placeholder="Masukkan token dari Admin"
                           class="w-full px-4 py-2.5 rounded-xl bg-white border border-[#E5D3AF] text-sm focus:outline-none focus:ring-2 focus:ring-[#790D16]">
                    <p class="text-xs text-[#6F635B] mt-1">Hubungi Admin sekolah untuk mendapatkan token sesuai peran Anda.</p>
                </div>

                {{-- Name + NIP --}}
                <div class="grid sm:grid-cols-2 gap-4">
                    <div>
                        <label for="name" class="block text-sm font-semibold text-[#2A1E1B] mb-1.5">Nama Lengkap <span class="text-[#790D16]">*</span></label>
                        <input id="name" name="name" type="text" value="{{ old('name') }}" required
                               placeholder="Nama lengkap"
                               class="w-full px-4 py-2.5 rounded-xl bg-white border border-[#E5D3AF] text-sm focus:outline-none focus:ring-2 focus:ring-[#790D16]">
                    </div>
                    <div>
                        <label for="nip" class="block text-sm font-semibold text-[#2A1E1B] mb-1.5">NIP <span class="text-[#790D16]">*</span></label>
                        <input id="nip" name="nip" type="text" value="{{ old('nip') }}" required
                               placeholder="Nomor Induk Pegawai"
                               class="w-full px-4 py-2.5 rounded-xl bg-white border border-[#E5D3AF] text-sm focus:outline-none focus:ring-2 focus:ring-[#790D16]">
                        <p class="text-xs text-[#6F635B] mt-1">NIP digunakan sebagai username login</p>
                    </div>
                </div>

                {{-- Email + Phone --}}
                <div class="grid sm:grid-cols-2 gap-4">
                    <div>
                        <label for="email" class="block text-sm font-semibold text-[#2A1E1B] mb-1.5">Email <span class="text-[#6F635B] font-normal">(opsional)</span></label>
                        <input id="email" name="email" type="email" value="{{ old('email') }}"
                               placeholder="email@sekolah.sch.id"
                               class="w-full px-4 py-2.5 rounded-xl bg-white border border-[#E5D3AF] text-sm focus:outline-none focus:ring-2 focus:ring-[#790D16]">
                    </div>
                    <div>
                        <label for="phone" class="block text-sm font-semibold text-[#2A1E1B] mb-1.5">No. HP <span class="text-[#6F635B] font-normal">(opsional)</span></label>
                        <input id="phone" name="phone" type="text" value="{{ old('phone') }}"
                               placeholder="08xxxxxxxxxx"
                               class="w-full px-4 py-2.5 rounded-xl bg-white border border-[#E5D3AF] text-sm focus:outline-none focus:ring-2 focus:ring-[#790D16]">
                    </div>
                </div>

                {{-- Rayon Teacher specific fields --}}
                <div id="rayon-fields" class="grid sm:grid-cols-2 gap-4">
                    <div>
                        <label for="subject" class="block text-sm font-semibold text-[#2A1E1B] mb-1.5">Mata Pelajaran</label>
                        <input id="subject" name="subject" type="text" value="{{ old('subject') }}"
                               placeholder="Contoh: Matematika / Produktif RPL"
                               class="w-full px-4 py-2.5 rounded-xl bg-white border border-[#E5D3AF] text-sm focus:outline-none focus:ring-2 focus:ring-[#790D16]">
                    </div>
                    <div>
                        <label for="rayon_id" class="block text-sm font-semibold text-[#2A1E1B] mb-1.5">Rayon Binaan <span class="text-[#790D16]">*</span></label>
                        <select id="rayon_id" name="rayon_id" required
                                class="w-full px-4 py-2.5 rounded-xl bg-white border border-[#E5D3AF] text-sm focus:outline-none focus:ring-2 focus:ring-[#790D16]">
                            <option value="">Pilih Rayon</option>
                            @foreach ($rayons as $rayon)
                                <option value="{{ $rayon->id }}" @selected(old('rayon_id') == $rayon->id)>
                                    {{ $rayon->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                {{-- Password + Confirm --}}
                <div class="grid sm:grid-cols-2 gap-4">
                    <div>
                        <label for="teacher_password" class="block text-sm font-semibold text-[#2A1E1B] mb-1.5">Kata Sandi <span class="text-[#790D16]">*</span></label>
                        <div class="relative">
                            <input id="teacher_password" name="password" type="password" required
                                   placeholder="Minimal 8 karakter"
                                   class="w-full px-4 py-2.5 pr-20 rounded-xl bg-white border border-[#E5D3AF] text-sm focus:outline-none focus:ring-2 focus:ring-[#790D16]">
                            <button type="button" onclick="togglePassword('teacher_password', this)"
                                    class="absolute right-3 top-1/2 -translate-y-1/2 text-xs font-semibold text-[#6F635B] hover:text-[#790D16] cursor-pointer select-none">Lihat</button>
                        </div>
                    </div>
                    <div>
                        <label for="teacher_password_confirmation" class="block text-sm font-semibold text-[#2A1E1B] mb-1.5">Konfirmasi Kata Sandi <span class="text-[#790D16]">*</span></label>
                        <div class="relative">
                            <input id="teacher_password_confirmation" name="password_confirmation" type="password" required
                                   placeholder="Ulangi kata sandi"
                                   class="w-full px-4 py-2.5 pr-20 rounded-xl bg-white border border-[#E5D3AF] text-sm focus:outline-none focus:ring-2 focus:ring-[#790D16]">
                            <button type="button" onclick="togglePassword('teacher_password_confirmation', this)"
                                    class="absolute right-3 top-1/2 -translate-y-1/2 text-xs font-semibold text-[#6F635B] hover:text-[#790D16] cursor-pointer select-none">Lihat</button>
                        </div>
                    </div>
                </div>

                <label class="flex items-start gap-2.5 text-xs text-[#6F635B] cursor-pointer">
                    <input type="checkbox" name="terms" value="1" required class="mt-0.5 rounded border-[#E5D3AF] text-[#790D16]">
                    <span>Saya menyatakan data yang diisi benar dan siap mendampingi siswa sesuai kode etik.</span>
                </label>

                <button type="submit"
                        class="w-full py-3.5 px-6 rounded-xl bg-[#790D16] hover:bg-[#5E0A11] text-white font-semibold text-sm flex items-center justify-between transition cursor-pointer">
                    <span>Ajukan Pendaftaran Guru</span>
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 19.5l15-15m0 0H8.25m11.25 0v11.25"/></svg>
                </button>
            </form>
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

function toggleRoleFields(role) {
    const rayonFields  = document.getElementById('rayon-fields');
    const rayonSelect  = document.getElementById('rayon_id');
    const rayonSelectWrap = rayonSelect?.closest('div');

    if (role === 'counselor') {
        rayonFields.classList.add('hidden');
        if (rayonSelect) rayonSelect.removeAttribute('required');
    } else if (role === 'teacher') {
        rayonFields.classList.remove('hidden');
        if (rayonSelectWrap) rayonSelectWrap.classList.add('hidden');
        if (rayonSelect) rayonSelect.removeAttribute('required');
    } else {
        rayonFields.classList.remove('hidden');
        if (rayonSelectWrap) rayonSelectWrap.classList.remove('hidden');
        if (rayonSelect) rayonSelect.setAttribute('required', 'required');
    }
}

document.addEventListener('DOMContentLoaded', () => {
    toggleRoleFields(document.getElementById('role').value);
});
</script>
@endsection
