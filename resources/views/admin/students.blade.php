@extends('layouts.app')

@section('title', 'Direktori Data Siswa — SudutCerita')
@section('breadcrumb', 'Admin / Direktori Data Siswa')

@section('content')
<div>
    <h1 class="text-2xl font-bold text-[#2A1E1B]">Direktori Data Siswa</h1>
    <p class="text-sm text-[#6F635B]">Data siswa terdaftar beserta kelas, jurusan, dan rayon.</p>
</div>

<form method="GET" action="{{ route('admin.students.index') }}" class="bg-[#FAF6EE] border border-[#E5D3AF] rounded-2xl p-4 grid sm:grid-cols-5 gap-3">
    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama, NIS, email..."
           class="px-3.5 py-2 rounded-xl bg-white border border-[#E5D3AF] text-sm">
    <select name="grade_level" class="px-3.5 py-2 rounded-xl bg-white border border-[#E5D3AF] text-sm">
        <option value="">Semua Kelas</option>
        @foreach (['10' => 'Kelas X', '11' => 'Kelas XI', '12' => 'Kelas XII'] as $val => $label)
            <option value="{{ $val }}" @selected(request('grade_level') === $val)>{{ $label }}</option>
        @endforeach
    </select>
    <select name="major_id" class="px-3.5 py-2 rounded-xl bg-white border border-[#E5D3AF] text-sm">
        <option value="">Semua Jurusan</option>
        @foreach ($majors as $m)
            <option value="{{ $m->id }}" @selected(request('major_id') == $m->id)>{{ $m->code }}</option>
        @endforeach
    </select>
    <select name="rayon_id" class="px-3.5 py-2 rounded-xl bg-white border border-[#E5D3AF] text-sm">
        <option value="">Semua Rayon</option>
        @foreach ($rayons as $r)
            <option value="{{ $r->id }}" @selected(request('rayon_id') == $r->id)>{{ $r->name }}</option>
        @endforeach
    </select>
    <div class="flex gap-2">
        <button type="submit" class="flex-1 px-4 py-2 rounded-xl bg-[#790D16] text-white text-xs font-semibold cursor-pointer">Filter</button>
        <a href="{{ route('admin.students.index') }}" class="px-4 py-2 rounded-xl border border-[#E5D3AF] text-xs font-semibold flex items-center">Reset</a>
    </div>
</form>

<div class="bg-[#FAF6EE] border border-[#E5D3AF] rounded-3xl p-6">
    @if ($students->isEmpty())
        <div class="py-12 text-center bg-[#E5D3AF]/30 rounded-2xl border border-dashed border-[#E5D3AF]">
            <p class="text-sm font-semibold text-[#2A1E1B]">Belum ada data siswa.</p>
        </div>
    @else
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="text-xs uppercase text-[#6F635B] border-b border-[#E5D3AF]">
                    <tr>
                        <th class="pb-3 font-semibold">Nama & Email</th>
                        <th class="pb-3 font-semibold">NIS</th>
                        <th class="pb-3 font-semibold">Kelas</th>
                        <th class="pb-3 font-semibold">Jurusan</th>
                        <th class="pb-3 font-semibold">Rayon</th>
                        <th class="pb-3 font-semibold">Telepon</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#E5D3AF]/60">
                    @foreach ($students as $st)
                        <tr>
                            <td class="py-3.5">
                                <p class="font-semibold text-[#2A1E1B]">{{ $st->user?->name ?? '-' }}</p>
                                <p class="text-xs text-[#6F635B]">{{ $st->user?->email ?? '-' }}</p>
                            </td>
                            <td class="py-3.5 text-xs font-semibold text-[#2A1E1B]">{{ $st->nis }}</td>
                            <td class="py-3.5 text-xs text-[#6F635B]">Kelas {{ $st->grade_level }}</td>
                            <td class="py-3.5 text-xs text-[#6F635B]">{{ $st->major?->code ?? '-' }}</td>
                            <td class="py-3.5 text-xs text-[#6F635B]">{{ $st->rayon?->name ?? '-' }}</td>
                            <td class="py-3.5 text-xs text-[#6F635B]">{{ $st->phone ?? '-' }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="mt-5">{{ $students->links() }}</div>
    @endif
</div>
@endsection
