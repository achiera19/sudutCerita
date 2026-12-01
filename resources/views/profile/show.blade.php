@extends('layouts.app')

@section('title', 'Profil Saya — SudutCerita')
@section('breadcrumb', 'Akun / Profil Saya')

@section('content')
<div class="max-w-3xl space-y-6">
    <div>
        <h1 class="text-2xl font-bold text-[#790D16]">Profil Saya</h1>
        <p class="text-sm text-[#6F635B] mt-1">Kelola informasi akun dan kontak Anda di SudutCerita.</p>
    </div>

    <div class="bg-[#FAF6EE] border border-[#E5D3AF] rounded-3xl p-6 sm:p-8 space-y-6">
        <div class="grid sm:grid-cols-2 gap-4 pb-6 border-b border-[#E5D3AF]/70 text-xs">
            <div>
                <span class="text-[#6F635B]">Username / NIS / NIP</span>
                <p class="font-bold text-[#2A1E1B] text-sm mt-0.5">{{ $user->identifier }}</p>
            </div>
            <div>
                <span class="text-[#6F635B]">Peran Akun</span>
                <p class="font-bold text-[#790D16] text-sm mt-0.5">{{ strtoupper($user->role) }}</p>
            </div>
            @if ($user->isStudent() && $user->student)
                <div>
                    <span class="text-[#6F635B]">Kelas & Jurusan</span>
                    <p class="font-semibold text-[#2A1E1B] text-sm mt-0.5">
                        Kelas {{ $user->student->grade_level }} · {{ $user->student->major?->code ?? '-' }}
                    </p>
                </div>
                <div>
                    <span class="text-[#6F635B]">Rayon</span>
                    <p class="font-semibold text-[#2A1E1B] text-sm mt-0.5">{{ $user->student->rayon?->name ?? '-' }}</p>
                </div>
            @elseif (($user->isRayon() || $user->isTeacher()) && $user->teacher)
                <div>
                    <span class="text-[#6F635B]">Mata Pelajaran</span>
                    <p class="font-semibold text-[#2A1E1B] text-sm mt-0.5">{{ $user->teacher->subject ?? '-' }}</p>
                </div>
                @if ($user->isRayon())
                    <div>
                        <span class="text-[#6F635B]">Rayon Binaan</span>
                        <p class="font-semibold text-[#2A1E1B] text-sm mt-0.5">{{ $user->teacher->rayons->pluck('name')->implode(', ') ?: '-' }}</p>
                    </div>
                @endif
            @endif
        </div>

        <form method="POST" action="{{ route('profile.update') }}" class="space-y-4">
            @csrf
            @method('PATCH')

            <div>
                <label class="block text-sm font-semibold text-[#2A1E1B] mb-1.5">Nama Lengkap</label>
                <input type="text" name="name" value="{{ old('name', $user->name) }}" required
                       class="w-full px-4 py-2.5 rounded-xl bg-white border border-[#E5D3AF] text-sm focus:outline-none focus:ring-2 focus:ring-[#790D16]">
            </div>

            <div class="grid sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-semibold text-[#2A1E1B] mb-1.5">Email</label>
                    <input type="email" name="email" value="{{ old('email', $user->email) }}"
                           class="w-full px-4 py-2.5 rounded-xl bg-white border border-[#E5D3AF] text-sm focus:outline-none focus:ring-2 focus:ring-[#790D16]">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-[#2A1E1B] mb-1.5">Nomor Telepon</label>
                    @php
                        $phone = $user->student?->phone ?? $user->teacher?->phone ?? $user->counselor?->phone ?? '';
                    @endphp
                    <input type="text" name="phone" value="{{ old('phone', $phone) }}" placeholder="08xxxxxxxxxx"
                           class="w-full px-4 py-2.5 rounded-xl bg-white border border-[#E5D3AF] text-sm focus:outline-none focus:ring-2 focus:ring-[#790D16]">
                </div>
            </div>

            <button type="submit" class="px-6 py-2.5 rounded-full bg-[#790D16] hover:bg-[#5E0A11] text-white text-sm font-semibold cursor-pointer transition">
                Simpan Perubahan
            </button>
        </form>
    </div>
</div>
@endsection
