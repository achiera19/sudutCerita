@extends('layouts.app')

@section('title', 'Manajemen Data Konselor — SudutCerita')
@section('breadcrumb', 'Admin / Manajemen Data Konselor')

@section('content')
<div>
    <h1 class="text-2xl font-bold text-[#2A1E1B]">Manajemen Data Konselor (Guru BK)</h1>
    <p class="text-sm text-[#6F635B]">Daftar konselor, spesialisasi, beban kasus, dan ketersediaan.</p>
</div>

<form method="GET" action="{{ route('admin.counselors.index') }}" class="bg-[#FAF6EE] border border-[#E5D3AF] rounded-2xl p-4 grid sm:grid-cols-3 gap-3">
    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama, NIP, spesialisasi..."
           class="px-3.5 py-2 rounded-xl bg-white border border-[#E5D3AF] text-sm">
    <select name="is_available" class="px-3.5 py-2 rounded-xl bg-white border border-[#E5D3AF] text-sm">
        <option value="">Semua Ketersediaan</option>
        <option value="1" @selected(request('is_available') === '1')>Tersedia</option>
        <option value="0" @selected(request('is_available') === '0')>Tidak Tersedia</option>
    </select>
    <div class="flex gap-2">
        <button type="submit" class="flex-1 px-4 py-2 rounded-xl bg-[#790D16] text-white text-xs font-semibold cursor-pointer">Filter</button>
        <a href="{{ route('admin.counselors.index') }}" class="px-4 py-2 rounded-xl border border-[#E5D3AF] text-xs font-semibold flex items-center">Reset</a>
    </div>
</form>

<div class="bg-[#FAF6EE] border border-[#E5D3AF] rounded-3xl p-6">
    @if ($counselors->isEmpty())
        <div class="py-12 text-center bg-[#E5D3AF]/30 rounded-2xl border border-dashed border-[#E5D3AF]">
            <p class="text-sm font-semibold text-[#2A1E1B]">Belum ada data konselor.</p>
        </div>
    @else
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="text-xs uppercase text-[#6F635B] border-b border-[#E5D3AF]">
                    <tr>
                        <th class="pb-3 font-semibold">Nama & NIP</th>
                        <th class="pb-3 font-semibold">Spesialisasi</th>
                        <th class="pb-3 font-semibold">Kasus Ditangani</th>
                        <th class="pb-3 font-semibold">Ketersediaan</th>
                        <th class="pb-3 text-right font-semibold">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#E5D3AF]/60">
                    @foreach ($counselors as $c)
                        <tr>
                            <td class="py-3.5">
                                <p class="font-semibold text-[#2A1E1B]">{{ $c->user?->name ?? '-' }}</p>
                                <p class="text-xs text-[#6F635B]">NIP: {{ $c->nip }}</p>
                            </td>
                            <td class="py-3.5 text-xs text-[#6F635B]">{{ $c->specialization ?? '-' }}</td>
                            <td class="py-3.5 text-xs font-semibold text-[#2A1E1B]">{{ $c->stories_count }} aduan</td>
                            <td class="py-3.5">
                                <span class="px-2.5 py-1 rounded-full bg-[#AEC4D4]/50 text-xs font-semibold">
                                    {{ $c->is_available ? 'Tersedia' : 'Tidak Tersedia' }}
                                </span>
                            </td>
                            <td class="py-3.5 text-right">
                                <form method="POST" action="{{ route('admin.counselors.toggle', $c) }}">
                                    @csrf @method('PATCH')
                                    <button type="submit" class="px-3 py-1.5 rounded-xl border border-[#E5D3AF] text-xs font-semibold hover:bg-[#E5D3AF]/40 cursor-pointer">
                                        Ubah Status
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="mt-5">{{ $counselors->links() }}</div>
    @endif
</div>
@endsection
