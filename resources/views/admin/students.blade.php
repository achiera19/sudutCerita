@extends('layouts.app')

@section('title', 'Direktori Data Siswa — SudutCerita')
@section('breadcrumb', 'Admin / Direktori Data Siswa')

@section('content')
<div>
    <h1 class="text-2xl font-bold text-[#2A1E1B]">Direktori Data Siswa</h1>
    <p class="text-sm text-[#6F635B]">Data siswa terdaftar beserta kelas, jurusan, dan rayon.</p>
</div>

<div class="bg-[#FAF6EE] border border-[#E5D3AF] rounded-2xl p-4 grid sm:grid-cols-4 gap-3">
    <select id="filter-grade" class="px-3.5 py-2 rounded-xl bg-white border border-[#E5D3AF] text-sm">
        <option value="">Semua Kelas</option>
        @foreach (['10' => 'Kelas X', '11' => 'Kelas XI', '12' => 'Kelas XII'] as $val => $label)
            <option value="{{ $val }}">{{ $label }}</option>
        @endforeach
    </select>
    <select id="filter-major" class="px-3.5 py-2 rounded-xl bg-white border border-[#E5D3AF] text-sm">
        <option value="">Semua Jurusan</option>
        @foreach ($majors as $m)
            <option value="{{ $m->id }}">{{ $m->code }}</option>
        @endforeach
    </select>
    <select id="filter-rayon" class="px-3.5 py-2 rounded-xl bg-white border border-[#E5D3AF] text-sm">
        <option value="">Semua Rayon</option>
        @foreach ($rayons as $r)
            <option value="{{ $r->id }}">{{ $r->name }}</option>
        @endforeach
    </select>
    <div>
        <button type="button" id="btn-reset-filter" class="px-4 py-2 rounded-xl border border-[#E5D3AF] text-xs font-semibold hover:bg-[#E5D3AF]/40 transition cursor-pointer">Reset Filter</button>
    </div>
</div>

<div class="bg-[#FAF6EE] border border-[#E5D3AF] rounded-3xl p-6">
    <div class="overflow-x-auto">
        <table id="admin-students-table" class="w-full text-sm text-left">
            <thead>
                <tr>
                    <th>Nama & Email</th>
                    <th>NIS</th>
                    <th>Kelas</th>
                    <th>Jurusan</th>
                    <th>Rayon</th>
                    <th>Telepon</th>
                </tr>
            </thead>
        </table>
    </div>
</div>
@endsection

@push('scripts')
<script>
$(function () {
    const table = $('#admin-students-table').DataTable({
        processing: true,
        serverSide: true,
        ajax: {
            url: @json(route('admin.students.index')),
            data: function (d) {
                d.grade_level = $('#filter-grade').val();
                d.major_id = $('#filter-major').val();
                d.rayon_id = $('#filter-rayon').val();
            }
        },
        columns: [
            { data: 'student_info', name: 'student_info' },
            { data: 'nis', name: 'nis' },
            { data: 'grade', name: 'grade_level' },
            { data: 'major_code', name: 'major_code', orderable: false, searchable: false },
            { data: 'rayon_name', name: 'rayon_name', orderable: false, searchable: false },
            { data: 'phone_num', name: 'phone', orderable: false }
        ],
        language: {
            search: 'Cari:',
            lengthMenu: 'Tampilkan _MENU_',
            info: 'Menampilkan _START_–_END_ dari _TOTAL_ siswa',
            infoEmpty: 'Belum ada data siswa',
            emptyTable: 'Belum ada data siswa',
            zeroRecords: 'Tidak ada siswa yang cocok',
            paginate: { previous: '‹', next: '›' }
        }
    });

    $('#filter-grade, #filter-major, #filter-rayon').on('change', () => table.ajax.reload());
    $('#btn-reset-filter').on('click', () => {
        $('#filter-grade, #filter-major, #filter-rayon').val('');
        table.ajax.reload();
    });
});
</script>
@endpush
