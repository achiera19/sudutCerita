@extends('layouts.app')

@php
    $isGeneral = auth()->user()->isTeacherGeneral();
    $defaultType = $isGeneral ? 'student_report' : 'rayon_guidance';
    $selectedStudentId = request('student_id');
@endphp

@section('title', ($isGeneral ? 'Lapor Murid' : 'Catat Bimbingan / Lapor Murid') . ' — SudutCerita')
@section('breadcrumb', ($isGeneral ? 'Ruang Guru Umum' : 'Ruang Guru Rayon') . ' / Lapor Murid')

@section('content')
<div class="max-w-3xl space-y-4">
    <a href="{{ route('guidances.index') }}" class="text-xs font-semibold text-[#6F635B] hover:text-[#790D16]">← Kembali ke Riwayat Laporan</a>

    <div>
        <h1 class="text-2xl font-bold text-[#790D16]">{{ $isGeneral ? 'Lapor murid' : 'Catat Bimbingan / Lapor Murid' }}</h1>
        <p class="text-sm text-[#6F635B] mt-1">
            {{ $isGeneral ? 'Sampaikan laporan kondisi murid kepada Guru BK untuk pendampingan lebih lanjut.' : 'Catat hasil bimbingan rayon atau teruskan laporan murid ke Guru BK.' }}
        </p>
    </div>

    <form method="POST" action="{{ route('guidances.store') }}" class="bg-[#FAF6EE] border border-[#E5D3AF] rounded-3xl p-6 sm:p-8 space-y-5">
        @csrf

        <div class="grid sm:grid-cols-2 gap-4">
            <div>
                <label for="student_id" class="block text-sm font-semibold text-[#2A1E1B] mb-1.5">Siswa <span class="text-[#790D16]">*</span></label>
                <select id="student_id" name="student_id" required class="w-full px-4 py-2.5 rounded-xl bg-white border border-[#E5D3AF] text-sm focus:outline-none focus:ring-2 focus:ring-[#790D16]">
                    <option value="">Pilih Siswa</option>
                    @foreach ($students as $st)
                        <option value="{{ $st->id }}" @selected(old('student_id', $selectedStudentId) == $st->id)>
                            {{ $st->user?->name }} — {{ $st->nis }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="record_type" class="block text-sm font-semibold text-[#2A1E1B] mb-1.5">Jenis Catatan <span class="text-[#790D16]">*</span></label>
                <select id="record_type" name="record_type" required class="w-full px-4 py-2.5 rounded-xl bg-white border border-[#E5D3AF] text-sm focus:outline-none focus:ring-2 focus:ring-[#790D16]">
                    @if (! $isGeneral)
                        <option value="rayon_guidance" @selected(old('record_type', $defaultType) === 'rayon_guidance')>Bimbingan Rayon</option>
                    @endif
                    <option value="student_report" @selected(old('record_type', $defaultType) === 'student_report')>Laporan Murid ke BK</option>
                    <option value="student_report" @selected(old('record_type', $defaultType) === 'student_report')>Bimbingan Rayon</option>
                </select>
            </div>
        </div>

        <div class="grid sm:grid-cols-2 gap-4">
            <div>
                <label for="guidance_type" class="block text-sm font-semibold text-[#2A1E1B] mb-1.5">Topik / Kategori</label>
                <input id="guidance_type" type="text" name="guidance_type" value="{{ old('guidance_type') }}"
                       placeholder="Contoh: Akademik / Kedisiplinan / Sosial"
                       class="w-full px-4 py-2.5 rounded-xl bg-white border border-[#E5D3AF] text-sm focus:outline-none focus:ring-2 focus:ring-[#790D16]">
            </div>
            <div>
                <label for="counselor_id" class="block text-sm font-semibold text-[#2A1E1B] mb-1.5">Rujuk ke Konselor (Opsional)</label>
                <select id="counselor_id" name="counselor_id" class="w-full px-4 py-2.5 rounded-xl bg-white border border-[#E5D3AF] text-sm focus:outline-none focus:ring-2 focus:ring-[#790D16]">
                    <option value="">Tidak dirujuk / Umum</option>
                    @foreach ($counselors as $c)
                        <option value="{{ $c->id }}" @selected(old('counselor_id') == $c->id)>{{ $c->user?->name }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div>
            <label for="summary" class="block text-sm font-semibold text-[#2A1E1B] mb-1.5">Ringkasan Bimbingan / Laporan <span class="text-[#790D16]">*</span></label>
            <textarea id="summary" name="summary" rows="5" required placeholder="Tuliskan detail pembinaan atau laporan..."
                      class="w-full px-4 py-3 rounded-xl bg-white border border-[#E5D3AF] text-sm focus:outline-none focus:ring-2 focus:ring-[#790D16]">{{ old('summary') }}</textarea>
        </div>

        <button type="submit" class="px-6 py-3 rounded-full bg-[#790D16] hover:bg-[#5E0A11] text-white text-sm font-semibold cursor-pointer transition">
            Kirim Laporan
        </button>
    </form>
</div>
@endsection
