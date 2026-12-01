@extends('layouts.app')

@section('title', 'Manajemen Data Guru — SudutCerita')
@section('breadcrumb', 'Admin / Manajemen Data Guru')

@section('content')
<div>
    <h1 class="text-2xl font-bold text-[#2A1E1B]">Manajemen Data Guru</h1>
    <p class="text-sm text-[#6F635B]">Daftar Guru Rayon & Guru Mata Pelajaran.</p>
</div>

<form method="GET" action="{{ route('admin.teachers.index') }}" class="bg-[#FAF6EE] border border-[#E5D3AF] rounded-2xl p-4 grid sm:grid-cols-3 gap-3">
    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama, NIP, mapel..."
           class="px-3.5 py-2 rounded-xl bg-white border border-[#E5D3AF] text-sm">
    <select name="status" class="px-3.5 py-2 rounded-xl bg-white border border-[#E5D3AF] text-sm">
        <option value="">Semua Status Akun</option>
        @foreach (['active', 'pending', 'rejected'] as $st)
            <option value="{{ $st }}" @selected(request('status') === $st)>{{ ucfirst($st) }}</option>
        @endforeach
    </select>
    <div class="flex gap-2">
        <button type="submit" class="flex-1 px-4 py-2 rounded-xl bg-[#790D16] text-white text-xs font-semibold cursor-pointer">Filter</button>
        <a href="{{ route('admin.teachers.index') }}" class="px-4 py-2 rounded-xl border border-[#E5D3AF] text-xs font-semibold flex items-center">Reset</a>
    </div>
</form>

<div class="bg-[#FAF6EE] border border-[#E5D3AF] rounded-3xl p-6">
    @if ($teachers->isEmpty())
        <div class="py-12 text-center bg-[#E5D3AF]/30 rounded-2xl border border-dashed border-[#E5D3AF]">
            <p class="text-sm font-semibold text-[#2A1E1B]">Belum ada data guru.</p>
        </div>
    @else
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="text-xs uppercase text-[#6F635B] border-b border-[#E5D3AF]">
                    <tr>
                        <th class="pb-3 font-semibold">Nama</th>
                        <th class="pb-3 font-semibold">NIP</th>
                        <th class="pb-3 font-semibold">Mapel / Jabatan</th>
                        <th class="pb-3 font-semibold">Rayon Binaan</th>
                        <th class="pb-3 font-semibold">Status Akun</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#E5D3AF]/60">
                    @foreach ($teachers as $t)
                        <tr>
                            <td class="py-3.5 font-semibold text-[#2A1E1B]">{{ $t->user?->name ?? '-' }}</td>
                            <td class="py-3.5 text-xs text-[#6F635B]">{{ $t->nip }}</td>
                            <td class="py-3.5 text-xs text-[#6F635B]">{{ $t->subject ?? '-' }} · {{ $t->position ?? '-' }}</td>
                            <td class="py-3.5 text-xs text-[#2A1E1B]">{{ $t->rayons->pluck('name')->implode(', ') ?: '-' }}</td>
                            <td class="py-3.5">
                                <span class="px-2.5 py-1 rounded-full bg-[#AEC4D4]/50 text-xs font-semibold">{{ strtoupper($t->user?->status ?? '-') }}</span>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="mt-5">{{ $teachers->links() }}</div>
    @endif
</div>
@endsection
