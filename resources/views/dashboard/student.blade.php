@extends('layouts.app')

@section('title', 'Dashboard Siswa — SudutCerita')
@section('breadcrumb', 'Ruang Siswa / Ringkasan')

@section('content')
{{-- Welcome Header --}}
<div class="flex flex-wrap items-center justify-between gap-4">
    <div>
        <h1 class="text-2xl sm:text-3xl font-bold text-[#2A1E1B]">Selamat datang, {{ auth()->user()->name }}.</h1>
        <p class="text-sm text-[#6F635B] mt-1">Apa pun yang kamu rasakan hari ini, kamu bisa bercerita dengan aman.</p>
    </div>
    <a href="{{ route('stories.create') }}"
       class="px-5 py-3 rounded-2xl bg-[#790D16] hover:bg-[#5E0A11] text-white text-sm font-semibold transition">
        + Tulis Cerita
    </a>
</div>

{{-- At a Glance Metrics --}}
<div class="grid md:grid-cols-3 gap-5">
    <div class="bg-[#FAF6EE] border border-[#E5D3AF] rounded-3xl p-6">
        <div class="flex items-baseline gap-3">
            <span class="text-4xl font-bold text-[#790D16]">{{ $stats['active_stories'] }}</span>
            <span class="text-sm font-semibold text-[#2A1E1B]">Cerita aktif</span>
        </div>
        <p class="text-xs text-[#6F635B] mt-2">Menunggu & sedang ditinjau Guru BK</p>
    </div>
    <div class="bg-[#FAF6EE] border border-[#E5D3AF] rounded-3xl p-6">
        <div class="flex items-baseline gap-3">
            <span class="text-4xl font-bold text-[#2A1E1B]">{{ $stats['resolved_stories'] }}</span>
            <span class="text-sm font-semibold text-[#2A1E1B]">Cerita selesai</span>
        </div>
        <p class="text-xs text-[#6F635B] mt-2">Satu langkah sudah terlewati</p>
    </div>
    <div class="bg-[#FAF6EE] border border-[#E5D3AF] rounded-3xl p-6">
        <div class="flex items-baseline gap-3">
            <span class="text-4xl font-bold text-[#2A1E1B]">{{ $stats['upcoming_schedules'] }}</span>
            <span class="text-sm font-semibold text-[#2A1E1B]">Jadwal mendatang</span>
        </div>
        <p class="text-xs text-[#6F635B] mt-2">
            {{ $upcomingSchedule ? $upcomingSchedule->scheduled_date?->translatedFormat('l, d M Y') : 'Belum ada jadwal' }}
        </p>
    </div>
</div>

{{-- Main Workspace Grid --}}
<div class="grid lg:grid-cols-3 gap-6">
    {{-- Stories List --}}
    <div class="lg:col-span-2 bg-[#FAF6EE] border border-[#E5D3AF] rounded-3xl p-6 space-y-5">
        <div class="flex items-center justify-between">
            <h2 class="text-lg font-bold text-[#2A1E1B]">Cerita & keluhan saya</h2>
            <a href="{{ route('stories.index') }}" class="text-xs font-semibold text-[#790D16] hover:underline">Lihat semua →</a>
        </div>

        @if ($stories->isEmpty())
            <div class="py-10 text-center bg-[#E5D3AF]/30 rounded-2xl border border-dashed border-[#E5D3AF]">
                <p class="text-sm font-semibold text-[#2A1E1B]">Belum ada cerita yang dikirim.</p>
                <p class="text-xs text-[#6F635B] mt-1">Mulai tulis ceritamu kapan saja, bisa juga secara anonim.</p>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="text-xs uppercase text-[#6F635B] border-b border-[#E5D3AF]">
                        <tr>
                            <th class="pb-3 font-semibold">Cerita</th>
                            <th class="pb-3 font-semibold">Dikirim</th>
                            <th class="pb-3 font-semibold">Status</th>
                            <th class="pb-3 text-right font-semibold">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#E5D3AF]/60">
                        @foreach ($stories as $story)
                            <tr>
                                <td class="py-3.5 pr-4">
                                    <p class="font-semibold text-[#2A1E1B]">{{ $story->title }}</p>
                                    <p class="text-xs text-[#6F635B]">{{ $story->category?->name ?? 'Umum' }}</p>
                                </td>
                                <td class="py-3.5 text-xs text-[#6F635B]">{{ $story->created_at?->format('d M Y') }}</td>
                                <td class="py-3.5">
                                    <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-[#AEC4D4]/50 text-[#2A1E1B]">
                                        {{ strtoupper(str_replace('_', ' ', $story->status)) }}
                                    </span>
                                </td>
                                <td class="py-3.5 text-right">
                                    <a href="{{ route('stories.show', $story) }}" class="text-xs font-semibold text-[#790D16] hover:underline">
                                        Buka cerita →
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>

    {{-- Upcoming Schedule Card --}}
    <div class="bg-[#FAF6EE] border border-[#E5D3AF] rounded-3xl p-6 flex flex-col justify-between space-y-5">
        <div>
            <h2 class="text-lg font-bold text-[#2A1E1B]">Waktu untuk bicara.</h2>
            @if ($upcomingSchedule)
                <div class="mt-5 flex items-center justify-between border-b border-[#E5D3AF] pb-4">
                    <span class="text-4xl font-bold text-[#790D16]">{{ $upcomingSchedule->scheduled_date?->format('d') }}</span>
                    <div class="text-right">
                        <p class="text-xs text-[#6F635B]">{{ $upcomingSchedule->scheduled_date?->translatedFormat('l, F Y') }}</p>
                        <p class="text-base font-bold text-[#2A1E1B]">
                            {{ $upcomingSchedule->start_time ? \Carbon\Carbon::parse($upcomingSchedule->start_time)->format('H.i') : '--:--' }}–{{ $upcomingSchedule->end_time ? \Carbon\Carbon::parse($upcomingSchedule->end_time)->format('H.i') : '--:--' }}
                        </p>
                    </div>
                </div>
                <div class="mt-4 space-y-2 text-sm">
                    <p class="font-semibold text-[#2A1E1B]">{{ $upcomingSchedule->counselor?->user?->name ?? 'Guru BK' }}</p>
                    <p class="text-xs text-[#6F635B]">{{ ucfirst($upcomingSchedule->method) }} · {{ $upcomingSchedule->location_or_link ?? 'Ruang BK' }}</p>
                    <span class="inline-block px-3 py-1 rounded-full bg-[#AEC4D4]/50 text-xs font-semibold text-[#2A1E1B]">
                        {{ ucfirst($upcomingSchedule->status) }}
                    </span>
                </div>
            @else
                <div class="mt-5 py-8 text-center bg-[#E5D3AF]/30 rounded-2xl border border-dashed border-[#E5D3AF]">
                    <p class="text-sm font-medium text-[#2A1E1B]">Belum ada jadwal konseling.</p>
                    <p class="text-xs text-[#6F635B] mt-1">Ajukan jadwal jika butuh sesi tatap muka atau online.</p>
                </div>
            @endif
        </div>

        <a href="{{ route('counseling.index') }}" class="text-xs font-semibold text-[#790D16] hover:underline">
            Lihat detail jadwal →
        </a>
    </div>
</div>
@endsection
