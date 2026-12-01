@extends('layouts.print')

@section('title', 'Laporan Jadwal dan Realisasi Konseling — SudutCerita')

@section('content')
<h2 class="text-lg font-bold mb-4">Laporan Jadwal dan Realisasi Konseling</h2>

<table class="w-full text-xs border-collapse border border-[#E5D3AF]">
    <thead>
        <tr class="bg-[#F5EFE1]">
            <th class="border border-[#E5D3AF] p-2 text-left">No</th>
            <th class="border border-[#E5D3AF] p-2 text-left">Tanggal & Waktu</th>
            <th class="border border-[#E5D3AF] p-2 text-left">Siswa</th>
            <th class="border border-[#E5D3AF] p-2 text-left">Konselor</th>
            <th class="border border-[#E5D3AF] p-2 text-left">Metode</th>
            <th class="border border-[#E5D3AF] p-2 text-left">Lokasi / Link</th>
            <th class="border border-[#E5D3AF] p-2 text-left">Status</th>
        </tr>
    </thead>
    <tbody>
        @forelse ($schedules as $i => $s)
            <tr>
                <td class="border border-[#E5D3AF] p-2">{{ $i + 1 }}</td>
                <td class="border border-[#E5D3AF] p-2">{{ $s->scheduled_date?->format('d/m/Y') }} ({{ $s->start_time ? \Carbon\Carbon::parse($s->start_time)->format('H.i') : '--:--' }}–{{ $s->end_time ? \Carbon\Carbon::parse($s->end_time)->format('H.i') : '--:--' }})</td>
                <td class="border border-[#E5D3AF] p-2 font-semibold">{{ $s->student?->user?->name ?? '-' }}</td>
                <td class="border border-[#E5D3AF] p-2">{{ $s->counselor?->user?->name ?? '-' }}</td>
                <td class="border border-[#E5D3AF] p-2">{{ ucfirst($s->method) }}</td>
                <td class="border border-[#E5D3AF] p-2">{{ $s->location_or_link ?? '-' }}</td>
                <td class="border border-[#E5D3AF] p-2">{{ strtoupper($s->status) }}</td>
            </tr>
        @empty
            <tr><td colspan="7" class="border border-[#E5D3AF] p-4 text-center">Tidak ada data.</td></tr>
        @endforelse
    </tbody>
</table>
@endsection
