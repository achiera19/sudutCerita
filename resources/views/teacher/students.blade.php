@extends('layouts.app')

@section('title', 'Siswa Rayon — SudutCerita')
@section('breadcrumb', 'Ruang Guru Rayon / Siswa Rayon')

@section('content')
<div class="flex flex-wrap items-center justify-between gap-4">
    <div>
        <h1 class="text-2xl font-bold text-[#790D16]">Siswa rayon</h1>
        <p class="text-sm text-[#6F635B] mt-0.5">
            {{ $rayons->pluck('name')->implode(', ') ?: 'Belum ditugaskan ke rayon' }} · Siswa dalam pendampinganmu.
        </p>
    </div>
    <a href="{{ route('guidances.create') }}"
       class="px-5 py-2.5 rounded-full bg-[#790D16] hover:bg-[#5E0A11] text-white text-xs font-semibold transition">
        + Catat Bimbingan / Lapor
    </a>
</div>

<form method="GET" action="{{ route('teacher.students') }}" class="flex flex-wrap gap-3">
    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama atau NIS..."
           class="px-4 py-2 rounded-full bg-[#FAF6EE] border border-[#E5D3AF] text-sm w-64 focus:outline-none focus:ring-2 focus:ring-[#790D16]">
    <button type="submit" class="px-5 py-2 rounded-full bg-[#790D16] text-white text-xs font-semibold cursor-pointer">Cari</button>
    @if (request('search'))
        <a href="{{ route('teacher.students') }}" class="px-4 py-2 rounded-full border border-[#E5D3AF] text-xs font-semibold flex items-center">Reset</a>
    @endif
</form>

<div class="bg-[#FAF6EE] border border-[#E5D3AF] rounded-3xl p-6">
    @if ($students->isEmpty())
        <div class="py-12 text-center bg-[#E5D3AF]/30 rounded-2xl border border-dashed border-[#E5D3AF]">
            <p class="text-sm font-semibold text-[#2A1E1B]">Belum ada siswa pada rayon binaan Anda.</p>
            <p class="text-xs text-[#6F635B] mt-1">Pastikan Admin sudah menugaskan Anda sebagai pembimbing rayon.</p>
        </div>
    @else
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="text-xs uppercase text-[#6F635B] border-b border-[#E5D3AF]">
                    <tr>
                        <th class="pb-3 font-semibold">Nama / NIS</th>
                        <th class="pb-3 font-semibold">Tingkat</th>
                        <th class="pb-3 font-semibold">Jurusan</th>
                        <th class="pb-3 font-semibold">Rayon</th>
                        <th class="pb-3 text-right font-semibold">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#E5D3AF]/60">
                    @foreach ($students as $st)
                        <tr>
                            <td class="py-3.5 text-xs font-semibold text-[#2A1E1B]">
                                {{ $st->user?->name ?? '-' }}
                                <span class="block text-[#6F635B] font-normal">{{ $st->nis }}</span>
                            </td>
                            <td class="py-3.5 text-xs text-[#2A1E1B]">Kelas {{ $st->grade_level }}</td>
                            <td class="py-3.5 text-xs text-[#6F635B]">{{ $st->major?->code ?? '-' }}</td>
                            <td class="py-3.5 text-xs text-[#6F635B]">{{ $st->rayon?->name ?? '-' }}</td>
                            <td class="py-3.5 text-right">
                                <a href="{{ route('guidances.create', ['student_id' => $st->id]) }}" class="text-xs font-semibold text-[#790D16] hover:underline">
                                    Catat / Lapor →
                                </a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="mt-4">{{ $students->links() }}</div>
    @endif
</div>
@endsection
