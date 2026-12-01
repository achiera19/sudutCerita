@extends('layouts.app')

@section('title', 'Riwayat Tindak Lanjut Aduan — SudutCerita')
@section('breadcrumb', 'Tindak Lanjut / Riwayat')

@section('content')
<div class="flex flex-wrap items-center justify-between gap-4">
    <div>
        <h1 class="text-2xl font-bold text-[#2A1E1B]">Riwayat Tindak Lanjut Aduan</h1>
        <p class="text-sm text-[#6F635B] mt-0.5">Daftar tindakan dan penyelesaian kasus aduan siswa.</p>
    </div>
    <a href="{{ route('follow-ups.report.print', request()->query()) }}" class="px-4 py-2.5 rounded-xl bg-[#790D16] text-white text-xs font-semibold">
        Print / PDF Laporan Kasus
    </a>
</div>

<form method="GET" action="{{ route('follow-ups.index') }}" class="bg-[#FAF6EE] border border-[#E5D3AF] rounded-2xl p-4 grid sm:grid-cols-3 gap-3">
    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari tindakan, catatan, atau judul cerita..."
           class="px-3.5 py-2 rounded-xl bg-white border border-[#E5D3AF] text-sm">
    <select name="status" class="px-3.5 py-2 rounded-xl bg-white border border-[#E5D3AF] text-sm">
        <option value="">Semua Status</option>
        @foreach (['scheduled', 'completed', 'cancelled'] as $st)
            <option value="{{ $st }}" @selected(request('status') === $st)>{{ ucfirst($st) }}</option>
        @endforeach
    </select>
    <div class="flex gap-2">
        <button type="submit" class="flex-1 px-4 py-2 rounded-xl bg-[#790D16] text-white text-xs font-semibold cursor-pointer">Filter</button>
        <a href="{{ route('follow-ups.index') }}" class="px-4 py-2 rounded-xl border border-[#E5D3AF] text-xs font-semibold flex items-center">Reset</a>
    </div>
</form>

<div class="bg-[#FAF6EE] border border-[#E5D3AF] rounded-3xl p-6">
    @if ($followUps->isEmpty())
        <div class="py-12 text-center bg-[#E5D3AF]/30 rounded-2xl border border-dashed border-[#E5D3AF]">
            <p class="text-sm font-semibold text-[#2A1E1B]">Belum ada riwayat tindak lanjut aduan.</p>
        </div>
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
                        @if (auth()->user()->isCounselor())
                            <th class="pb-3 text-right font-semibold">Aksi</th>
                        @endif
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#E5D3AF]/60">
                    @foreach ($followUps as $fu)
                        <tr>
                            <td class="py-3.5 font-semibold text-[#2A1E1B] text-xs">
                                <a href="{{ route('stories.show', $fu->story_id) }}" class="hover:text-[#790D16] hover:underline">
                                    {{ $fu->story?->title ?? '-' }}
                                </a>
                            </td>
                            <td class="py-3.5 text-xs text-[#6F635B]">{{ $fu->counselor?->user?->name ?? '-' }}</td>
                            <td class="py-3.5 text-xs text-[#2A1E1B]">{{ $fu->action_taken }}</td>
                            <td class="py-3.5 text-xs text-[#6F635B]">{{ $fu->follow_up_date?->format('d M Y H:i') }}</td>
                            <td class="py-3.5">
                                <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-[#AEC4D4]/50">{{ strtoupper($fu->status) }}</span>
                            </td>
                            @if (auth()->user()->isCounselor())
                                <td class="py-3.5 text-right">
                                    @if ($fu->status === 'scheduled')
                                        <form method="POST" action="{{ route('follow-ups.complete', $fu) }}">
                                            @csrf @method('PATCH')
                                            <button type="submit" class="px-3 py-1 rounded-lg bg-[#790D16] text-white text-xs font-semibold cursor-pointer">Selesaikan</button>
                                        </form>
                                    @else
                                        <span class="text-xs text-[#6F635B]">—</span>
                                    @endif
                                </td>
                            @endif
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="mt-5">{{ $followUps->links() }}</div>
    @endif
</div>
@endsection
