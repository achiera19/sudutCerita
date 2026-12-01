@extends('layouts.print')

@section('title', 'Laporan Tindak Lanjut Kasus — SudutCerita')

@section('content')
<h2 class="text-lg font-bold mb-4">Laporan Tindak Lanjut Kasus</h2>

<table class="w-full text-xs border-collapse border border-[#E5D3AF]">
    <thead>
        <tr class="bg-[#F5EFE1]">
            <th class="border border-[#E5D3AF] p-2 text-left">No</th>
            <th class="border border-[#E5D3AF] p-2 text-left">Judul Aduan</th>
            <th class="border border-[#E5D3AF] p-2 text-left">Konselor</th>
            <th class="border border-[#E5D3AF] p-2 text-left">Tindakan</th>
            <th class="border border-[#E5D3AF] p-2 text-left">Catatan</th>
            <th class="border border-[#E5D3AF] p-2 text-left">Tanggal</th>
            <th class="border border-[#E5D3AF] p-2 text-left">Status</th>
        </tr>
    </thead>
    <tbody>
        @forelse ($followUps as $i => $fu)
            <tr>
                <td class="border border-[#E5D3AF] p-2">{{ $i + 1 }}</td>
                <td class="border border-[#E5D3AF] p-2 font-semibold">{{ $fu->story?->title ?? '-' }}</td>
                <td class="border border-[#E5D3AF] p-2">{{ $fu->counselor?->user?->name ?? '-' }}</td>
                <td class="border border-[#E5D3AF] p-2">{{ $fu->action_taken }}</td>
                <td class="border border-[#E5D3AF] p-2">{{ $fu->notes ?? '-' }}</td>
                <td class="border border-[#E5D3AF] p-2">{{ $fu->follow_up_date?->format('d/m/Y H:i') }}</td>
                <td class="border border-[#E5D3AF] p-2">{{ strtoupper($fu->status) }}</td>
            </tr>
        @empty
            <tr><td colspan="7" class="border border-[#E5D3AF] p-4 text-center">Tidak ada data.</td></tr>
        @endforelse
    </tbody>
</table>
@endsection
