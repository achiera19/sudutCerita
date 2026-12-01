@extends('layouts.auth')

@section('title', 'Daftar Siswa – SudutCerita')

@section('content')
@php $rayonsEmpty = $rayons->isEmpty(); @endphp

<div class="min-h-screen flex flex-col">
    <header class="max-w-7xl w-full mx-auto px-6 pt-6">
        <div class="bg-[#FAF6EE] border border-[#E5D3AF] rounded-full px-6 py-3 flex items-center justify-between shadow-sm">
            <a href="{{ route('home') }}" class="flex items-center gap-3">
                <img src="{{ asset('images/sudutcerita-logo.jpg') }}" alt="SudutCerita" class="w-11 h-11 rounded-xl object-cover border border-[#E5D3AF]">
                <span class="text-lg font-bold tracking-tight text-[#790D16]">SudutCerita</span>
            </a>
            <div class="flex items-center gap-4 text-sm font-semibold">
                <a href="{{ route('login') }}" class="text-[#790D16] hover:opacity-75 transition">Login</a>
                <a href="{{ route('register') }}" class="px-5 py-2.5 rounded-full bg-[#790D16] text-white">Register</a>
            </div>
        </div>
    </header>

    <main class="flex-1 max-w-7xl w-full mx-auto px-6 py-10 grid lg:grid-cols-2 gap-12 items-start">
        {{-- Left: Brand Story --}}
        <div class="hidden lg:flex flex-col space-y-6 pt-8 sticky top-8">
            <span class="text-xs font-bold tracking-[0.18em] uppercase text-[#790D16]">PENDAFTARAN SISWA</span>
            <h1 class="text-4xl font-bold leading-tight text-[#2A1E1B]">
                Mulai cerita pertamamu<br>dengan aman.
            </h1>
            <p class="text-base text-[#6F635B] max-w-md leading-relaxed">
                Lengkapi data diri dan rayonmu agar Guru BK dan pembimbing rayon dapat mendampingi dengan tepat.
            </p>
            <div class="bg-[#E5D3AF]/50 border border-[#E5D3AF] rounded-3xl p-8 flex flex-col items-center text-center max-w-md">
                <img src="{{ asset('images/sudutcerita-logo.jpg') }}" alt="SudutCerita" class="w-40 h-40 rounded-3xl object-cover border border-[#E5D3AF]">
                <p class="mt-4 font-semibold text-[#2A1E1B]">Setiap cerita layak didengar.</p>
                <span class="mt-2 inline-block px-4 py-1.5 rounded-full bg-[#AEC4D4]/50 text-xs font-semibold text-[#2A1E1B]">
                    Privasi Terjaga · Opsi Anonim
                </span>
            </div>
        </div>

        {{-- Right: Student Registration Form --}}
        <div class="bg-[#FAF6EE] border border-[#E5D3AF] rounded-3xl p-8 sm:p-10 shadow-sm w-full">
            <div class="flex items-center justify-between mb-6">
                <a href="{{ route('home') }}" class="text-xs font-medium text-[#6F635B] hover:text-[#790D16]">← Kembali ke beranda</a>
                <a href="{{ route('register.teacher') }}" class="text-xs font-semibold text-[#790D16] hover:underline">Daftar sebagai Guru →</a>
            </div>

            <div class="mb-6">
                <h2 class="text-2xl font-bold text-[#2A1E1B]">Daftar Akun Siswa</h2>
                <p class="text-sm text-[#6F635B] mt-1">Isi identitas siswa sesuai data sekolah. NIS digunakan untuk login.</p>
            </div>

            @if ($rayonsEmpty)
                <div class="mb-5 p-4 rounded-2xl bg-[#E5D3AF]/70 border border-[#790D16]/30 text-sm text-[#790D16] font-medium">
                    Pendaftaran siswa sementara belum dapat diproses karena data rayon masih kosong. Hubungi Admin sekolah.
                </div>
            @endif

            @if ($errors->any())
                <div class="mb-5 p-4 rounded-2xl bg-[#790D16]/10 border border-[#790D16]/30 text-sm text-[#790D16] space-y-1">
                    @foreach ($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <form method="POST" action="{{ route('register.process') }}" class="space-y-4">
                @csrf

                {{-- Name --}}
                <div>
                    <label for="name" class="block text-sm font-semibold text-[#2A1E1B] mb-1.5">Nama Lengkap</label>
                    <input id="name" name="name" type="text" value="{{ old('name') }}" required
                           placeholder="Nama lengkap sesuai absen"
                           class="w-full px-4 py-2.5 rounded-xl bg-white border border-[#E5D3AF] text-sm focus:outline-none focus:ring-2 focus:ring-[#790D16]">
                </div>

                {{-- NIS + Email --}}
                <div class="grid sm:grid-cols-2 gap-4">
                    <div>
                        <label for="nis" class="block text-sm font-semibold text-[#2A1E1B] mb-1.5">NIS <span class="text-[#790D16]">*</span></label>
                        <input id="nis" name="nis" type="text" value="{{ old('nis') }}" required
                               placeholder="Nomor Induk Siswa"
                               class="w-full px-4 py-2.5 rounded-xl bg-white border border-[#E5D3AF] text-sm focus:outline-none focus:ring-2 focus:ring-[#790D16]">
                        <p class="text-xs text-[#6F635B] mt-1">NIS digunakan sebagai username login</p>
                    </div>
                    <div>
                        <label for="email" class="block text-sm font-semibold text-[#2A1E1B] mb-1.5">Email <span class="text-[#6F635B] font-normal">(opsional)</span></label>
                        <input id="email" name="email" type="email" value="{{ old('email') }}"
                               placeholder="nama@sekolah.sch.id"
                               class="w-full px-4 py-2.5 rounded-xl bg-white border border-[#E5D3AF] text-sm focus:outline-none focus:ring-2 focus:ring-[#790D16]">
                    </div>
                </div>

                {{-- Grade + Major --}}
                <div class="grid sm:grid-cols-2 gap-4">
                    <div>
                        <label for="grade_level" class="block text-sm font-semibold text-[#2A1E1B] mb-1.5">Tingkat Kelas <span class="text-[#790D16]">*</span></label>
                        <select id="grade_level" name="grade_level" required
                                class="w-full px-4 py-2.5 rounded-xl bg-white border border-[#E5D3AF] text-sm focus:outline-none focus:ring-2 focus:ring-[#790D16]">
                            <option value="">Pilih Tingkat</option>
                            @foreach (['10' => 'Kelas X (10)', '11' => 'Kelas XI (11)', '12' => 'Kelas XII (12)'] as $val => $label)
                                <option value="{{ $val }}" @selected(old('grade_level') == $val)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label for="major_id" class="block text-sm font-semibold text-[#2A1E1B] mb-1.5">Jurusan</label>
                        <select id="major_id" name="major_id"
                                class="w-full px-4 py-2.5 rounded-xl bg-white border border-[#E5D3AF] text-sm focus:outline-none focus:ring-2 focus:ring-[#790D16]">
                            <option value="">Pilih Jurusan</option>
                            @foreach ($majors as $major)
                                <option value="{{ $major->id }}" @selected(old('major_id') == $major->id)>
                                    {{ $major->code }} – {{ $major->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                {{-- Rayon --}}
                <div>
                    <label for="rayon_id" class="block text-sm font-semibold text-[#2A1E1B] mb-1.5">Rayon <span class="text-[#790D16]">*</span></label>
                    <select id="rayon_id" name="rayon_id" {{ $rayonsEmpty ? 'disabled' : 'required' }}
                            class="w-full px-4 py-2.5 rounded-xl bg-white border border-[#E5D3AF] text-sm focus:outline-none focus:ring-2 focus:ring-[#790D16] disabled:bg-[#E5D3AF]/40">
                        @if ($rayonsEmpty)
                            <option value="">Belum ada data rayon saat ini</option>
                        @else
                            <option value="">Pilih Rayon</option>
                            @foreach ($rayons as $rayon)
                                <option value="{{ $rayon->id }}" @selected(old('rayon_id') == $rayon->id)>
                                    {{ $rayon->name }}
                                </option>
                            @endforeach
                        @endif
                    </select>
                </div>

                {{-- Password --}}
                <div class="grid sm:grid-cols-2 gap-4">
                    <div>
                        <label for="reg_password" class="block text-sm font-semibold text-[#2A1E1B] mb-1.5">Kata Sandi <span class="text-[#790D16]">*</span></label>
                        <div class="relative">
                            <input id="reg_password" name="password" type="password" required
                                   placeholder="Minimal 8 karakter"
                                   class="w-full px-4 py-2.5 pr-20 rounded-xl bg-white border border-[#E5D3AF] text-sm focus:outline-none focus:ring-2 focus:ring-[#790D16]">
                            <button type="button" onclick="togglePassword('reg_password', this)"
                                    class="absolute right-3 top-1/2 -translate-y-1/2 text-xs font-semibold text-[#6F635B] hover:text-[#790D16] cursor-pointer select-none">Lihat</button>
                        </div>
                    </div>
                    <div>
                        <label for="reg_password_confirmation" class="block text-sm font-semibold text-[#2A1E1B] mb-1.5">Konfirmasi Kata Sandi <span class="text-[#790D16]">*</span></label>
                        <div class="relative">
                            <input id="reg_password_confirmation" name="password_confirmation" type="password" required
                                   placeholder="Ulangi kata sandi"
                                   class="w-full px-4 py-2.5 pr-20 rounded-xl bg-white border border-[#E5D3AF] text-sm focus:outline-none focus:ring-2 focus:ring-[#790D16]">
                            <button type="button" onclick="togglePassword('reg_password_confirmation', this)"
                                    class="absolute right-3 top-1/2 -translate-y-1/2 text-xs font-semibold text-[#6F635B] hover:text-[#790D16] cursor-pointer select-none">Lihat</button>
                        </div>
                    </div>
                </div>

                <label class="flex items-start gap-2.5 text-xs text-[#6F635B] pt-1 cursor-pointer">
                    <input type="checkbox" name="terms" value="1" required class="mt-0.5 rounded border-[#E5D3AF] text-[#790D16] focus:ring-[#790D16]">
                    <span>Saya menyetujui ketentuan penggunaan dan menjaga kerahasiaan data di platform SudutCerita.</span>
                </label>

                <button type="submit"
                        @disabled($rayonsEmpty)
                        class="w-full py-3.5 px-6 rounded-xl bg-[#790D16] hover:bg-[#5E0A11] disabled:bg-[#6F635B]/40 disabled:cursor-not-allowed text-white font-semibold text-sm flex items-center justify-between transition cursor-pointer">
                    <span>{{ $rayonsEmpty ? 'Pendaftaran Ditutup (Data Rayon Kosong)' : 'Daftar sebagai Siswa' }}</span>
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 19.5l15-15m0 0H8.25m11.25 0v11.25"/></svg>
                </button>
            </form>

            <p class="mt-6 text-sm text-[#6F635B] text-center">
                Sudah punya akun? <a href="{{ route('login') }}" class="font-semibold text-[#790D16] hover:underline">Masuk di sini →</a>
            </p>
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
