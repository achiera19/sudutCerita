@extends('layouts.app')

@section('title', 'Dashboard Admin — SudutCerita')
@section('breadcrumb', 'Ruang Admin / Ringkasan')

@section('content')
<div class="flex flex-wrap items-center justify-between gap-4">
    <div>
        <h1 class="text-2xl sm:text-3xl font-bold text-[#2A1E1B]">Ruang kelola SudutCerita.</h1>
        <p class="text-sm text-[#6F635B] mt-1">Jaga ruang yang tertata agar setiap cerita mendapat pendampingan terbaik.</p>
    </div>
    <a href="{{ route('admin.master.index') }}"
       class="px-5 py-3 rounded-2xl bg-[#790D16] hover:bg-[#5E0A11] text-white text-sm font-semibold transition">
        Kelola Token & Master Data
    </a>
</div>

<div class="grid md:grid-cols-3 gap-5">
    <div class="bg-[#FAF6EE] border border-[#E5D3AF] rounded-3xl p-6">
        <div class="flex items-baseline gap-3">
            <span class="text-4xl font-bold text-[#2A1E1B]">{{ $stats['active_users'] }}</span>
            <span class="text-sm font-semibold text-[#2A1E1B]">Pengguna aktif</span>
        </div>
        <p class="text-xs text-[#6F635B] mt-2">{{ $stats['students_count'] }} siswa · {{ $stats['teachers_count'] }} guru & konselor</p>
    </div>
    <div class="bg-[#FAF6EE] border border-[#E5D3AF] rounded-3xl p-6">
        <div class="flex items-baseline gap-3">
            <span class="text-4xl font-bold text-[#790D16]">{{ $stats['pending_approvals'] }}</span>
            <span class="text-sm font-semibold text-[#2A1E1B]">Menunggu persetujuan</span>
        </div>
        <p class="text-xs text-[#6F635B] mt-2">Akun guru / konselor baru</p>
    </div>
    <div class="bg-[#FAF6EE] border border-[#E5D3AF] rounded-3xl p-6">
        <div class="flex items-baseline gap-3">
            <span class="text-4xl font-bold text-[#2A1E1B]">{{ $stats['total_stories'] }}</span>
            <span class="text-sm font-semibold text-[#2A1E1B]">Total keluhan</span>
        </div>
        <p class="text-xs text-[#6F635B] mt-2">
            {{ $stats['pending_stories'] }} menunggu · {{ $stats['in_review_stories'] }} diproses · {{ $stats['resolved_stories'] }} selesai
        </p>
    </div>
</div>

{{-- Pending Teacher Approvals --}}
<div class="bg-[#FAF6EE] border border-[#E5D3AF] rounded-3xl p-6 space-y-4">
    <div class="flex items-center justify-between">
        <div class="flex items-center gap-3">
            <h2 class="text-lg font-bold text-[#2A1E1B]">Guru baru, siap mendampingi.</h2>
            <span class="px-3 py-1 rounded-full bg-[#AEC4D4]/50 text-xs font-semibold text-[#2A1E1B]">
                {{ $stats['pending_approvals'] }} menunggu
            </span>
        </div>
        <a href="{{ route('admin.approvals.index') }}" class="text-xs font-semibold text-[#790D16] hover:underline">Lihat pengajuan →</a>
    </div>

    @if ($pendingUsers->isEmpty())
        <div class="py-8 text-center bg-[#E5D3AF]/30 rounded-2xl border border-dashed border-[#E5D3AF]">
            <p class="text-sm font-semibold text-[#2A1E1B]">Tidak ada pengajuan akun guru yang menunggu.</p>
        </div>
    @else
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="text-xs uppercase text-[#6F635B] border-b border-[#E5D3AF]">
                    <tr>
                        <th class="pb-3 font-semibold">Nama</th>
                        <th class="pb-3 font-semibold">Peran</th>
                        <th class="pb-3 font-semibold">Identifier</th>
                        <th class="pb-3 text-right font-semibold">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#E5D3AF]/60">
                    @foreach ($pendingUsers as $pending)
                        <tr>
                            <td class="py-3 font-semibold text-[#2A1E1B]">{{ $pending->name }}</td>
                            <td class="py-3">
                                <span class="px-2.5 py-1 rounded-full bg-[#AEC4D4]/50 text-xs font-semibold">{{ ucfirst($pending->role) }}</span>
                            </td>
                            <td class="py-3 text-xs text-[#6F635B]">{{ $pending->identifier }}</td>
                            <td class="py-3 text-right space-x-2">
                                <form method="POST" action="{{ route('admin.approvals.approve', $pending) }}" class="inline">
                                    @csrf @method('PATCH')
                                    <button type="submit" class="px-3 py-1.5 rounded-lg bg-[#790D16] text-white text-xs font-semibold cursor-pointer">Setujui</button>
                                </form>
                                <form method="POST" action="{{ route('admin.approvals.reject', $pending) }}" class="inline">
                                    @csrf @method('PATCH')
                                    <button type="submit" class="px-3 py-1.5 rounded-lg border border-[#E5D3AF] text-xs font-semibold text-[#790D16] cursor-pointer">Tolak</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>
@endsection
