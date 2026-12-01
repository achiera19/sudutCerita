@extends('layouts.app')

@section('title', 'Riwayat Bimbingan Rayon — SudutCerita')
@section('breadcrumb', 'Bimbingan Rayon / Riwayat')

@section('content')
<div class="flex flex-wrap items-center justify-between gap-4">
    <div>
        <h1 class="text-2xl font-bold text-[#2A1E1B]">Riwayat Bimbingan Rayon & Laporan Guru</h1>
        <p class="text-sm text-[#6F635B] mt-0.5">Rekam jejak pembinaan rayon dan rujukan ke Guru BK.</p>
    </div>
    @if (auth()->user()->isRayon() || auth()->user()->isTeacher())
        <a href="{{ route('guidances.create') }}" class="px-5 py-2.5 rounded-xl bg-[#790D16] text-white text-xs font-semibold">
            + Catat Bimbingan / Lapor
        </a>
    @endif
</div>

<form method="GET" action="{{ route('guidances.index') }}" class="bg-[#FAF6EE] border border-[#E5D3AF] rounded-2xl p-4 grid sm:grid-cols-4 gap-3">
    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari siswa atau ringkasan..."
           class="px-3.5 py-2 rounded-xl bg-white border border-[#E5D3AF] text-sm">
    <select name="record_type" class="px-3.5 py-2 rounded-xl bg-white border border-[#E5D3AF] text-sm">
        <option value="">Semua Tipe</option>
        <option value="rayon_guidance" @selected(request('record_type') === 'rayon_guidance')>Bimbingan Rayon</option>
        <option value="student_report" @selected(request('record_type') === 'student_report')>Laporan Murid</option>
    </select>
    <select name="status" class="px-3.5 py-2 rounded-xl bg-white border border-[#E5D3AF] text-sm">
        <option value="">Semua Status</option>
        @foreach (['pending', 'in_review', 'in_progress', 'completed', 'closed'] as $st)
            <option value="{{ $st }}" @selected(request('status') === $st)>{{ strtoupper(str_replace('_', ' ', $st)) }}</option>
        @endforeach
    </select>
    <div class="flex gap-2">
        <button type="submit" class="flex-1 px-4 py-2 rounded-xl bg-[#790D16] text-white text-xs font-semibold cursor-pointer">Filter</button>
        <a href="{{ route('guidances.index') }}" class="px-4 py-2 rounded-xl border border-[#E5D3AF] text-xs font-semibold flex items-center">Reset</a>
    </div>
</form>

<div class="bg-[#FAF6EE] border border-[#E5D3AF] rounded-3xl p-6">
    @if ($guidances->isEmpty())
        <div class="py-12 text-center bg-[#E5D3AF]/30 rounded-2xl border border-dashed border-[#E5D3AF]">
            <p class="text-sm font-semibold text-[#2A1E1B]">Belum ada data bimbingan rayon.</p>
        </div>
    @else
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="text-xs uppercase text-[#6F635B] border-b border-[#E5D3AF]">
                    <tr>
                        <th class="pb-3 font-semibold">Siswa</th>
                        <th class="pb-3 font-semibold">Guru</th>
                        <th class="pb-3 font-semibold">Tipe</th>
                        <th class="pb-3 font-semibold">Ringkasan</th>
                        <th class="pb-3 font-semibold">Status</th>
                        @if (auth()->user()->isCounselor())
                            <th class="pb-3 text-right font-semibold">Tindak Lanjut BK</th>
                        @endif
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#E5D3AF]/60">
                    @foreach ($guidances as $g)
                        <tr>
                            <td class="py-3.5 text-xs font-semibold text-[#2A1E1B]">
                                {{ $g->student?->user?->name ?? '-' }}
                                <span class="block text-[#6F635B] font-normal">{{ $g->student?->rayon?->name ?? '' }}</span>
                            </td>
                            <td class="py-3.5 text-xs text-[#6F635B]">{{ $g->teacher?->user?->name ?? '-' }}</td>
                            <td class="py-3.5 text-xs text-[#6F635B]">{{ $g->record_type }}</td>
                            <td class="py-3.5 text-xs text-[#2A1E1B] max-w-xs">{{ $g->summary }}</td>
                            <td class="py-3.5">
                                <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-[#AEC4D4]/50">
                                    {{ strtoupper(str_replace('_', ' ', $g->status)) }}
                                </span>
                            </td>
                            @if (auth()->user()->isCounselor())
                                <td class="py-3.5 text-right">
                                    <form method="POST" action="{{ route('guidances.update', $g) }}" class="inline-flex gap-1.5">
                                        @csrf @method('PATCH')
                                        <select name="status" class="px-2 py-1 rounded-lg bg-white border border-[#E5D3AF] text-xs">
                                            @foreach (['pending', 'in_review', 'in_progress', 'completed', 'closed'] as $st)
                                                <option value="{{ $st }}" @selected($g->status === $st)>{{ ucfirst($st) }}</option>
                                            @endforeach
                                        </select>
                                        <button type="submit" class="px-2.5 py-1 rounded-lg bg-[#790D16] text-white text-xs font-semibold cursor-pointer">Simpan</button>
                                    </form>
                                </td>
                            @endif
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="mt-5">{{ $guidances->links() }}</div>
    @endif
</div>
@endsection
