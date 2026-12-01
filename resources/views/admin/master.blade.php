@extends('layouts.app')

@section('title', 'Master Data & Token — SudutCerita')
@section('breadcrumb', 'Admin / Rayon, Jurusan & Token')

@section('content')
<div class="grid lg:grid-cols-2 gap-6">
    {{-- Token Registrasi --}}
    <div class="bg-[#FAF6EE] border border-[#E5D3AF] rounded-3xl p-6 space-y-4">
        <h2 class="text-lg font-bold text-[#2A1E1B]">Token Registrasi Guru & Konselor</h2>
        <form method="POST" action="{{ route('admin.tokens.store') }}" class="grid sm:grid-cols-3 gap-2.5">
            @csrf
            <select name="role" required class="px-3 py-2 rounded-xl bg-white border border-[#E5D3AF] text-xs">
                <option value="rayon">Guru Rayon</option>
                <option value="counselor">Konselor (BK)</option>
                <option value="teacher">Guru Umum</option>
            </select>
            <input type="text" name="description" placeholder="Keterangan token" class="px-3 py-2 rounded-xl bg-white border border-[#E5D3AF] text-xs">
            <button type="submit" class="px-4 py-2 rounded-xl bg-[#790D16] text-white text-xs font-semibold cursor-pointer">+ Generate Token</button>
        </form>

        <div class="divide-y divide-[#E5D3AF]/60 text-xs">
            @forelse ($tokens as $tok)
                <div class="py-2.5 flex items-center justify-between gap-2">
                    <div>
                        @php
                            $tokenRoleLabel = match($tok->role) {
                                'rayon' => 'GURU RAYON',
                                'counselor' => 'KONSELOR BK',
                                'teacher' => 'GURU UMUM',
                                default => strtoupper($tok->role),
                            };
                        @endphp
                        <span class="font-semibold text-[#2A1E1B]">{{ $tokenRoleLabel }}</span> ·
                        <span class="text-[#6F635B]">{{ $tok->token_hint }}</span>
                        <p class="text-[#6F635B]">{{ $tok->description ?? '-' }}</p>
                    </div>
                    <form method="POST" action="{{ route('admin.tokens.toggle', $tok) }}">
                        @csrf @method('PATCH')
                        <button type="submit" class="px-2.5 py-1 rounded-lg {{ $tok->is_active ? 'bg-[#AEC4D4]/50' : 'bg-[#E5D3AF]' }} font-semibold cursor-pointer">
                            {{ $tok->is_active ? 'Aktif' : 'Nonaktif' }}
                        </button>
                    </form>
                </div>
            @empty
                <p class="py-4 text-xs text-[#6F635B]">Belum ada token.</p>
            @endforelse
        </div>
    </div>

    {{-- Rayon --}}
    <div class="bg-[#FAF6EE] border border-[#E5D3AF] rounded-3xl p-6 space-y-4">
        <h2 class="text-lg font-bold text-[#2A1E1B]">Data Rayon</h2>
        <form method="POST" action="{{ route('admin.rayons.store') }}" class="grid sm:grid-cols-3 gap-2.5">
            @csrf
            <input type="text" name="name" required placeholder="Nama Rayon (mis. Cisarua 1)" class="px-3 py-2 rounded-xl bg-white border border-[#E5D3AF] text-xs">
            <select name="counselor_teacher_id" class="px-3 py-2 rounded-xl bg-white border border-[#E5D3AF] text-xs">
                <option value="">Pembimbing (Opsional)</option>
                @foreach ($teachers as $t)
                    <option value="{{ $t->id }}">{{ $t->user?->name }}</option>
                @endforeach
            </select>
            <button type="submit" class="px-4 py-2 rounded-xl bg-[#790D16] text-white text-xs font-semibold cursor-pointer">+ Tambah Rayon</button>
        </form>

        <div class="divide-y divide-[#E5D3AF]/60 text-xs">
            @forelse ($rayons as $r)
                <div class="py-2.5 flex items-center justify-between">
                    <div>
                        <span class="font-semibold text-[#2A1E1B]">{{ $r->name }}</span>
                        <span class="text-[#6F635B]">({{ $r->students_count }} siswa)</span>
                    </div>
                    <form method="POST" action="{{ route('admin.rayons.destroy', $r) }}">
                        @csrf @method('DELETE')
                        <button type="submit" class="text-[#790D16] font-semibold hover:underline cursor-pointer">Hapus</button>
                    </form>
                </div>
            @empty
                <p class="py-4 text-xs text-[#6F635B]">Belum ada data rayon.</p>
            @endforelse
        </div>
    </div>

    {{-- Jurusan --}}
    <div class="bg-[#FAF6EE] border border-[#E5D3AF] rounded-3xl p-6 space-y-4 lg:col-span-2">
        <h2 class="text-lg font-bold text-[#2A1E1B]">Data Jurusan</h2>
        <form method="POST" action="{{ route('admin.majors.store') }}" class="grid sm:grid-cols-3 gap-2.5 max-w-2xl">
            @csrf
            <input type="text" name="code" required placeholder="Kode (mis. PPLG)" class="px-3 py-2 rounded-xl bg-white border border-[#E5D3AF] text-xs">
            <input type="text" name="name" required placeholder="Nama Jurusan" class="px-3 py-2 rounded-xl bg-white border border-[#E5D3AF] text-xs">
            <button type="submit" class="px-4 py-2 rounded-xl bg-[#790D16] text-white text-xs font-semibold cursor-pointer">+ Tambah Jurusan</button>
        </form>
        <div class="flex flex-wrap gap-2">
            @foreach ($majors as $m)
                <span class="px-3 py-1.5 rounded-xl bg-white border border-[#E5D3AF] text-xs font-medium">
                    <strong>{{ $m->code }}</strong> — {{ $m->name }} ({{ $m->students_count }})
                </span>
            @endforeach
        </div>
    </div>
</div>
@endsection
