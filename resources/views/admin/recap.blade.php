@extends('layouts.app')

@section('title', 'Rekapitulasi Layanan — SudutCerita')
@section('breadcrumb', 'Admin / Rekapitulasi Layanan')

@section('content')
@php
    $formatTime = fn (?string $t): string => $t ? \Carbon\Carbon::parse($t)->format('H.i') : '--:--';
@endphp

<div class="flex flex-wrap items-center justify-between gap-4">
    <div>
        <h1 class="text-2xl font-bold text-[#790D16]">Rekapitulasi Layanan</h1>
        <p class="text-sm text-[#6F635B] mt-0.5">Pemantauan status layanan konseling, aduan, tindak lanjut, dan bimbingan rayon (hanya baca).</p>
    </div>

    {{-- Export options per active tab --}}
    <div class="flex flex-wrap gap-2">
        @if ($tab === 'stories')
            <a href="{{ route('stories.report.csv') }}" class="px-4 py-2 rounded-full border border-[#E5D3AF] bg-[#FAF6EE] text-xs font-semibold hover:bg-[#E5D3AF]/40 transition">Export CSV Aduan</a>
            <a href="{{ route('stories.report.print') }}" class="px-4 py-2 rounded-full bg-[#790D16] text-white text-xs font-semibold hover:bg-[#5E0A11] transition">Print / PDF Aduan</a>
        @elseif ($tab === 'follow_ups')
            <a href="{{ route('follow-ups.report.print') }}" class="px-4 py-2 rounded-full bg-[#790D16] text-white text-xs font-semibold hover:bg-[#5E0A11] transition">Print / PDF Tindak Lanjut</a>
        @elseif ($tab === 'counseling')
            <a href="{{ route('counseling.report.csv') }}" class="px-4 py-2 rounded-full border border-[#E5D3AF] bg-[#FAF6EE] text-xs font-semibold hover:bg-[#E5D3AF]/40 transition">Export CSV Konseling</a>
            <a href="{{ route('counseling.report.print') }}" class="px-4 py-2 rounded-full bg-[#790D16] text-white text-xs font-semibold hover:bg-[#5E0A11] transition">Print / PDF Konseling</a>
        @else
            <a href="{{ route('stories.report.print') }}" class="px-4 py-2 rounded-full bg-[#790D16] text-white text-xs font-semibold hover:bg-[#5E0A11] transition">Print Rekap Aduan</a>
        @endif
    </div>
</div>

{{-- Unified Navigation Tabs --}}
<div class="flex flex-wrap gap-2">
    @foreach ([
        'stories' => 'Keluhan Masuk',
        'follow_ups' => 'Tindak Lanjut',
        'counseling' => 'Jadwal Konseling',
        'guidances' => 'Bimbingan Rayon',
    ] as $key => $label)
        <a href="{{ route('admin.recap.index', ['tab' => $key]) }}"
           class="px-5 py-2.5 rounded-full text-xs font-semibold transition {{ $tab === $key ? 'bg-[#790D16] text-white shadow-sm' : 'bg-[#FAF6EE] border border-[#E5D3AF] text-[#790D16] hover:bg-[#E5D3AF]/40' }}">
            {{ $label }}
        </a>
    @endforeach
</div>

{{-- Search & Status Filter --}}
<form method="GET" action="{{ route('admin.recap.index') }}" class="bg-[#FAF6EE] border border-[#E5D3AF] rounded-2xl p-4 grid sm:grid-cols-3 gap-3">
    <input type="hidden" name="tab" value="{{ $tab }}">
    <input type="text" name="search" value="{{ $search }}" placeholder="Cari nama siswa, judul, atau ringkasan..."
           class="px-3.5 py-2 rounded-xl bg-white border border-[#E5D3AF] text-sm">
    <select name="status" class="px-3.5 py-2 rounded-xl bg-white border border-[#E5D3AF] text-sm">
        <option value="">Semua Status</option>
        @foreach (['pending', 'in_review', 'in_progress', 'scheduled', 'approved', 'completed', 'resolved', 'closed', 'cancelled'] as $st)
            <option value="{{ $st }}" @selected($status === $st)>{{ strtoupper(str_replace('_', ' ', $st)) }}</option>
        @endforeach
    </select>
    <div class="flex gap-2">
        <button type="submit" class="flex-1 px-4 py-2 rounded-xl bg-[#790D16] text-white text-xs font-semibold cursor-pointer">Filter</button>
        <a href="{{ route('admin.recap.index', ['tab' => $tab]) }}" class="px-4 py-2 rounded-xl border border-[#E5D3AF] text-xs font-semibold flex items-center">Reset</a>
    </div>
</form>

{{-- Read-Only Content per Tab --}}
<div class="bg-[#FAF6EE] border border-[#E5D3AF] rounded-3xl p-6">
    @if ($tab === 'stories')
        @if ($stories->isEmpty())
            <p class="py-10 text-center text-sm text-[#6F635B]">Belum ada data keluhan masuk.</p>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="text-xs uppercase text-[#6F635B] border-b border-[#E5D3AF]">
                        <tr>
                            <th class="pb-3 font-semibold">Judul</th>
                            <th class="pb-3 font-semibold">Siswa</th>
                            <th class="pb-3 font-semibold">Kategori</th>
                            <th class="pb-3 font-semibold">Konselor</th>
                            <th class="pb-3 font-semibold">Status</th>
                            <th class="pb-3 text-right font-semibold">Detail</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#E5D3AF]/60">
                        @foreach ($stories as $story)
                            <tr>
                                <td class="py-3.5 font-semibold text-[#2A1E1B] text-xs">{{ $story->title }}</td>
                                <td class="py-3.5 text-xs text-[#6F635B]">{{ $story->is_anonymous ? 'Anonim' : ($story->student?->user?->name ?? '-') }}</td>
                                <td class="py-3.5 text-xs text-[#6F635B]">{{ $story->category?->name ?? 'Umum' }}</td>
                                <td class="py-3.5 text-xs text-[#6F635B]">{{ $story->counselor?->user?->name ?? 'Belum ditugaskan' }}</td>
                                <td class="py-3.5">
                                    <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-[#AEC4D4]/50">{{ strtoupper(str_replace('_', ' ', $story->status)) }}</span>
                                </td>
                                <td class="py-3.5 text-right">
                                    <a href="{{ route('stories.show', $story) }}" class="text-xs font-semibold text-[#790D16] hover:underline">Lihat →</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="mt-4">{{ $stories->links() }}</div>
        @endif

    @elseif ($tab === 'follow_ups')
        @if ($followUps->isEmpty())
            <p class="py-10 text-center text-sm text-[#6F635B]">Belum ada riwayat tindak lanjut.</p>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="text-xs uppercase text-[#6F635B] border-b border-[#E5D3AF]">
                        <tr>
                            <th class="pb-3 font-semibold">Judul Aduan</th>
                            <th class="pb-3 font-semibold">Konselor</th>
                            <th class="pb-3 font-semibold">Tindakan</th>
                            <th class="pb-3 font-semibold">Tanggal</th>
                            <th class="pb-3 font-semibold">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#E5D3AF]/60">
                        @foreach ($followUps as $fu)
                            <tr>
                                <td class="py-3.5 font-semibold text-[#2A1E1B] text-xs">{{ $fu->story?->title ?? '-' }}</td>
                                <td class="py-3.5 text-xs text-[#6F635B]">{{ $fu->counselor?->user?->name ?? '-' }}</td>
                                <td class="py-3.5 text-xs text-[#2A1E1B]">{{ $fu->action_taken }}</td>
                                <td class="py-3.5 text-xs text-[#6F635B]">{{ $fu->follow_up_date?->format('d M Y H:i') }}</td>
                                <td class="py-3.5">
                                    <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-[#AEC4D4]/50">{{ strtoupper($fu->status) }}</span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="mt-4">{{ $followUps->links() }}</div>
        @endif

    @elseif ($tab === 'counseling')
        @if ($schedules->isEmpty())
            <p class="py-10 text-center text-sm text-[#6F635B]">Belum ada jadwal konseling.</p>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="text-xs uppercase text-[#6F635B] border-b border-[#E5D3AF]">
                        <tr>
                            <th class="pb-3 font-semibold">Tanggal & Waktu</th>
                            <th class="pb-3 font-semibold">Siswa</th>
                            <th class="pb-3 font-semibold">Konselor</th>
                            <th class="pb-3 font-semibold">Metode / Lokasi</th>
                            <th class="pb-3 font-semibold">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#E5D3AF]/60">
                        @foreach ($schedules as $s)
                            <tr>
                                <td class="py-3.5 text-xs">
                                    <span class="font-semibold text-[#2A1E1B]">{{ $s->scheduled_date?->translatedFormat('d M Y') ?? '-' }}</span>
                                    <span class="block text-[#6F635B]">{{ $formatTime($s->start_time) }}–{{ $formatTime($s->end_time) }} WIB</span>
                                </td>
                                <td class="py-3.5 text-xs font-semibold text-[#2A1E1B]">{{ $s->student?->user?->name ?? '-' }}</td>
                                <td class="py-3.5 text-xs text-[#6F635B]">{{ $s->counselor?->user?->name ?? '-' }}</td>
                                <td class="py-3.5 text-xs text-[#6F635B]">{{ $s->method === 'online' ? 'Daring' : 'Tatap muka' }} · {{ $s->location_or_link ?: 'Ruang BK' }}</td>
                                <td class="py-3.5">
                                    <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-[#AEC4D4]/50">{{ strtoupper($s->status) }}</span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="mt-4">{{ $schedules->links() }}</div>
        @endif

    @else
        @if ($guidances->isEmpty())
            <p class="py-10 text-center text-sm text-[#6F635B]">Belum ada data bimbingan rayon / laporan guru.</p>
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
                                    <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-[#AEC4D4]/50">{{ strtoupper(str_replace('_', ' ', $g->status)) }}</span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="mt-4">{{ $guidances->links() }}</div>
        @endif
    @endif
</div>
@endsection
