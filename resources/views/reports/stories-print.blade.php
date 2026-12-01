@extends('layouts.print')

@section('title', 'Rekapitulasi Aduan Siswa — SudutCerita')

@section('content')
<h2 class="text-lg font-bold mb-4">Rekapitulasi Aduan Siswa</h2>

<table class="w-full text-xs border-collapse border border-[#E5D3AF]">
    <thead>
        <tr class="bg-[#F5EFE1]">
            <th class="border border-[#E5D3AF] p-2 text-left">No</th>
            <th class="border border-[#E5D3AF] p-2 text-left">Judul Aduan</th>
            <th class="border border-[#E5D3AF] p-2 text-left">Siswa</th>
            <th class="border border-[#E5D3AF] p-2 text-left">Kategori</th>
            <th class="border border-[#E5D3AF] p-2 text-left">Konselor</th>
            <th class="border border-[#E5D3AF] p-2 text-left">Status</th>
            <th class="border border-[#E5D3AF] p-2 text-left">Tanggal</th>
        </tr>
    </thead>
    <tbody>
        @forelse ($stories as $i => $s)
            <tr>
                <td class="border border-[#E5D3AF] p-2">{{ $i + 1 }}</td>
                <td class="border border-[#E5D3AF] p-2 font-semibold">{{ $s->title }}</td>
                <td class="border border-[#E5D3AF] p-2">{{ $s->is_anonymous ? 'Anonim' : ($s->student?->user?->name ?? '-') }}</td>
                <td class="border border-[#E5D3AF] p-2">{{ $s->category?->name ?? '-' }}</td>
                <td class="border border-[#E5D3AF] p-2">{{ $s->counselor?->user?->name ?? '-' }}</td>
                <td class="border border-[#E5D3AF] p-2">{{ strtoupper($s->status) }}</td>
                <td class="border border-[#E5D3AF] p-2">{{ $s->created_at?->format('d/m/Y') }}</td>
            </tr>
        @empty
            <tr><td colspan="7" class="border border-[#E5D3AF] p-4 text-center">Tidak ada data.</td></tr>
        @endforelse
    </tbody>
</table>
@endsection
