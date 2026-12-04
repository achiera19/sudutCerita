@extends('layouts.app')

@section('title', 'Siswa Rayon — SudutCerita')
@section('breadcrumb', 'Ruang Guru Rayon / Siswa Rayon')

@section('content')
<div class="flex flex-wrap items-center justify-between gap-4">
    <div>
        <h1 class="text-2xl font-bold text-[#790D16]">Siswa rayon</h1>
        <p class="text-sm text-[#6F635B] mt-0.5">
            {{ $rayons->pluck('name')->implode(', ') ?: 'Belum ditugaskan ke rayon' }} · Siswa dalam pendampinganmu.
        </p>
    </div>
    <a href="{{ route('guidances.create') }}"
       class="px-5 py-2.5 rounded-full bg-[#790D16] hover:bg-[#5E0A11] text-white text-xs font-semibold transition">
        + Catat Bimbingan / Lapor
    </a>
</div>

<div class="bg-[#FAF6EE] border border-[#E5D3AF] rounded-3xl p-6">
    <div class="overflow-x-auto">
        <table id="rayon-students-table" class="w-full text-sm text-left">
            <thead>
                <tr>
                    <th>Nama / NIS</th>
                    <th>Tingkat</th>
                    <th>Jurusan</th>
                    <th>Rayon</th>
                    <th class="text-right">Aksi</th>
                </tr>
            </thead>
        </table>
    </div>
</div>
@endsection

@push('scripts')
<script>
$(function () {
    $('#rayon-students-table').DataTable({
        processing: true,
        serverSide: true,
        ajax: @json(route('teacher.students')),
        columns: [
            { data: 'student_name', name: 'student_name' },
            { data: 'grade', name: 'grade_level' },
            { data: 'major_code', name: 'major_code', orderable: false, searchable: false },
            { data: 'rayon_name', name: 'rayon_name', orderable: false, searchable: false },
            { data: 'action', name: 'action', orderable: false, searchable: false, className: 'text-right' }
        ],
        language: {
            search: 'Cari:',
            lengthMenu: 'Tampilkan _MENU_',
            info: 'Menampilkan _START_–_END_ dari _TOTAL_ siswa',
            infoEmpty: 'Belum ada siswa pada rayon binaan Anda',
            emptyTable: 'Belum ada siswa pada rayon binaan Anda',
            zeroRecords: 'Tidak ada siswa yang cocok',
            paginate: { previous: '‹', next: '›' }
        }
    });
});
</script>
@endpush
