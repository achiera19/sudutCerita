@extends('layouts.app')

@php $isGeneral = auth()->user()->isTeacherGeneral(); @endphp

@section('title', ($isGeneral ? 'Dashboard Guru Umum' : 'Dashboard Guru Rayon') . ' — SudutCerita')
@section('breadcrumb', ($isGeneral ? 'Ruang Guru Umum' : 'Ruang Guru Rayon') . ' / Ringkasan')

@section('content')
<div class="flex flex-wrap items-center justify-between gap-4">
    <div>
        <h1 class="text-2xl sm:text-3xl font-bold text-[#2A1E1B]">Halo, {{ auth()->user()->name }}.</h1>
        <p class="text-sm text-[#6F635B] mt-1">
            {{ $isGeneral ? 'Catat laporan siswa dan teruskan ke Guru BK bila diperlukan pendampingan.' : 'Pantau bimbingan siswa rayon dan teruskan laporan ke Guru BK bila diperlukan.' }}
        </p>
    </div>
    <a href="{{ route('guidances.create') }}"
       class="px-5 py-2.5 rounded-full bg-[#790D16] hover:bg-[#5E0A11] text-white text-sm font-semibold transition">
        {{ $isGeneral ? 'Lapor murid' : '+ Catat Bimbingan / Lapor' }}
    </a>
</div>

<div class="grid md:grid-cols-3 gap-5">
    <div class="bg-[#FAF6EE] border border-[#E5D3AF] rounded-3xl p-6">
        <div class="flex items-baseline gap-3">
            <span class="text-4xl font-bold text-[#790D16]">{{ $stats['total_guidances'] }}</span>
            <span class="text-sm font-semibold text-[#2A1E1B]">{{ $isGeneral ? 'Laporan terkirim' : 'Total Bimbingan' }}</span>
        </div>
        <p class="text-xs text-[#6F635B] mt-2">{{ $isGeneral ? 'Total laporan murid ke Guru BK' : 'Catatan rayon & laporan murid' }}</p>
    </div>
    <div class="bg-[#FAF6EE] border border-[#E5D3AF] rounded-3xl p-6">
        <div class="flex items-baseline gap-3">
            <span class="text-4xl font-bold text-[#2A1E1B]">{{ $stats['pending_guidances'] }}</span>
            <span class="text-sm font-semibold text-[#2A1E1B]">{{ $isGeneral ? 'Sedang ditinjau' : 'Menunggu Tindak Lanjut' }}</span>
        </div>
        <p class="text-xs text-[#6F635B] mt-2">Menunggu respons Guru BK</p>
    </div>
    <div class="bg-[#FAF6EE] border border-[#E5D3AF] rounded-3xl p-6">
        @if ($isGeneral)
            <div class="flex items-baseline gap-3">
                <span class="text-4xl font-bold text-[#2A1E1B]">{{ max(0, $stats['total_guidances'] - $stats['pending_guidances']) }}</span>
                <span class="text-sm font-semibold text-[#2A1E1B]">Selesai</span>
            </div>
            <p class="text-xs text-[#6F635B] mt-2">Laporan telah ditindaklanjuti</p>
        @else
            <div class="flex items-baseline gap-3">
                <span class="text-4xl font-bold text-[#2A1E1B]">{{ $stats['rayon_students'] }}</span>
                <span class="text-sm font-semibold text-[#2A1E1B]">Siswa Binaan Rayon</span>
            </div>
            <p class="text-xs text-[#6F635B] mt-2">{{ $rayons->pluck('name')->implode(', ') ?: 'Belum ditugaskan ke rayon' }}</p>
        @endif
    </div>
</div>

<div class="bg-[#FAF6EE] border border-[#E5D3AF] rounded-3xl p-6 space-y-5">
    <div class="flex items-center justify-between">
        <h2 class="text-lg font-bold text-[#2A1E1B]">Riwayat Bimbingan Terbaru</h2>
        <a href="{{ route('guidances.index') }}" class="text-xs font-semibold text-[#790D16] hover:underline">Lihat semua →</a>
    </div>

    @if ($guidances->isEmpty())
        <div class="py-10 text-center bg-[#E5D3AF]/30 rounded-2xl border border-dashed border-[#E5D3AF]">
            <p class="text-sm font-semibold text-[#2A1E1B]">Belum ada catatan bimbingan.</p>
            <p class="text-xs text-[#6F635B] mt-1">Klik "+ Catat Bimbingan / Lapor" untuk mulai mencatat.</p>
        </div>
    @else
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="text-xs uppercase text-[#6F635B] border-b border-[#E5D3AF]">
                    <tr>
                        <th class="pb-3 font-semibold">Siswa</th>
                        <th class="pb-3 font-semibold">Jenis</th>
                        <th class="pb-3 font-semibold">Ringkasan</th>
                        <th class="pb-3 font-semibold">Tanggal</th>
                        <th class="pb-3 font-semibold">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#E5D3AF]/60">
                    @foreach ($guidances as $item)
                        <tr>
                            <td class="py-3.5 font-semibold text-[#2A1E1B]">{{ $item->student?->user?->name ?? '-' }}</td>
                            <td class="py-3.5 text-xs text-[#6F635B]">{{ $item->record_type }}</td>
                            <td class="py-3.5 text-xs text-[#2A1E1B] max-w-md truncate">{{ $item->summary }}</td>
                            <td class="py-3.5 text-xs text-[#6F635B]">{{ $item->guidance_date?->format('d M Y') }}</td>
                            <td class="py-3.5">
                                <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-[#AEC4D4]/50 text-[#2A1E1B]">
                                    {{ strtoupper(str_replace('_', ' ', $item->status)) }}
                                </span>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>
@endsection
