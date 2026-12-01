@extends('layouts.app')

@section('title', 'Dashboard Guru BK — SudutCerita')
@section('breadcrumb', 'Ruang Guru BK / Ringkasan')

@section('content')
<div class="flex flex-wrap items-center justify-between gap-4">
    <div>
        <h1 class="text-2xl sm:text-3xl font-bold text-[#2A1E1B]">Ruang Konselor, {{ auth()->user()->name }}.</h1>
        <p class="text-sm text-[#6F635B] mt-1">Kelola keluhan masuk, jadwalkan sesi konseling, dan pantau tindak lanjut.</p>
    </div>
    <div class="flex items-center gap-2.5">
        <a href="{{ route('stories.report.print') }}" class="px-4 py-2.5 rounded-xl border border-[#E5D3AF] bg-[#FAF6EE] text-xs font-semibold text-[#2A1E1B] hover:bg-[#E5D3AF]/40">
            Cetak Rekap Aduan
        </a>
        <a href="{{ route('stories.index') }}" class="px-5 py-2.5 rounded-xl bg-[#790D16] hover:bg-[#5E0A11] text-white text-xs font-semibold">
            Buka Manajemen Aduan
        </a>
    </div>
</div>

<div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-5">
    <div class="bg-[#FAF6EE] border border-[#E5D3AF] rounded-3xl p-6">
        <span class="text-3xl font-bold text-[#790D16]">{{ $stats['pending_stories'] }}</span>
        <p class="text-sm font-semibold text-[#2A1E1B] mt-1">Aduan Menunggu</p>
    </div>
    <div class="bg-[#FAF6EE] border border-[#E5D3AF] rounded-3xl p-6">
        <span class="text-3xl font-bold text-[#2A1E1B]">{{ $stats['in_review_stories'] }}</span>
        <p class="text-sm font-semibold text-[#2A1E1B] mt-1">Sedang Ditinjau</p>
    </div>
    <div class="bg-[#FAF6EE] border border-[#E5D3AF] rounded-3xl p-6">
        <span class="text-3xl font-bold text-[#2A1E1B]">{{ $stats['resolved_stories'] }}</span>
        <p class="text-sm font-semibold text-[#2A1E1B] mt-1">Kasus Selesai</p>
    </div>
    <div class="bg-[#FAF6EE] border border-[#E5D3AF] rounded-3xl p-6">
        <span class="text-3xl font-bold text-[#2A1E1B]">{{ $stats['upcoming_schedules'] }}</span>
        <p class="text-sm font-semibold text-[#2A1E1B] mt-1">Jadwal Konseling</p>
    </div>
</div>

<div class="grid lg:grid-cols-3 gap-6">
    <div class="lg:col-span-2 bg-[#FAF6EE] border border-[#E5D3AF] rounded-3xl p-6 space-y-4">
        <div class="flex items-center justify-between">
            <h2 class="text-lg font-bold text-[#2A1E1B]">Keluhan Masuk Terbaru</h2>
            <a href="{{ route('stories.index') }}" class="text-xs font-semibold text-[#790D16] hover:underline">Lihat semua →</a>
        </div>

        @if ($stories->isEmpty())
            <div class="py-10 text-center bg-[#E5D3AF]/30 rounded-2xl border border-dashed border-[#E5D3AF]">
                <p class="text-sm font-semibold text-[#2A1E1B]">Belum ada aduan masuk.</p>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="text-xs uppercase text-[#6F635B] border-b border-[#E5D3AF]">
                        <tr>
                            <th class="pb-3 font-semibold">Judul</th>
                            <th class="pb-3 font-semibold">Siswa</th>
                            <th class="pb-3 font-semibold">Kategori</th>
                            <th class="pb-3 font-semibold">Status</th>
                            <th class="pb-3 text-right font-semibold">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#E5D3AF]/60">
                        @foreach ($stories as $story)
                            <tr>
                                <td class="py-3 font-semibold text-[#2A1E1B]">{{ $story->title }}</td>
                                <td class="py-3 text-xs text-[#6F635B]">
                                    {{ $story->is_anonymous ? 'Anonim' : ($story->student?->user?->name ?? '-') }}
                                </td>
                                <td class="py-3 text-xs text-[#6F635B]">{{ $story->category?->name ?? 'Umum' }}</td>
                                <td class="py-3">
                                    <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-[#AEC4D4]/50 text-[#2A1E1B]">
                                        {{ strtoupper(str_replace('_', ' ', $story->status)) }}
                                    </span>
                                </td>
                                <td class="py-3 text-right">
                                    <a href="{{ route('stories.show', $story) }}" class="text-xs font-semibold text-[#790D16] hover:underline">Tinjau →</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>

    <div class="bg-[#FAF6EE] border border-[#E5D3AF] rounded-3xl p-6 space-y-4">
        <div class="flex items-center justify-between">
            <h2 class="text-lg font-bold text-[#2A1E1B]">Agenda Konseling</h2>
            <a href="{{ route('counseling.index') }}" class="text-xs font-semibold text-[#790D16] hover:underline">Semua →</a>
        </div>

        @if ($upcomingSchedules->isEmpty())
            <div class="py-8 text-center bg-[#E5D3AF]/30 rounded-2xl border border-dashed border-[#E5D3AF]">
                <p class="text-xs text-[#6F635B]">Belum ada agenda konseling mendatang.</p>
            </div>
        @else
            <div class="space-y-3">
                @foreach ($upcomingSchedules as $schedule)
                    <div class="p-3.5 rounded-2xl bg-white border border-[#E5D3AF]">
                        <p class="text-sm font-semibold text-[#2A1E1B]">{{ $schedule->student?->user?->name ?? '-' }}</p>
                        <p class="text-xs text-[#6F635B] mt-0.5">
                            {{ $schedule->scheduled_date?->format('d M Y') }} · {{ $schedule->start_time ? \Carbon\Carbon::parse($schedule->start_time)->format('H.i') : '--:--' }}–{{ $schedule->end_time ? \Carbon\Carbon::parse($schedule->end_time)->format('H.i') : '--:--' }} WIB
                        </p>
                        <span class="inline-block mt-2 px-2.5 py-0.5 rounded-full bg-[#AEC4D4]/50 text-[11px] font-semibold">
                            {{ ucfirst($schedule->method) }} · {{ ucfirst($schedule->status) }}
                        </span>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</div>
@endsection
