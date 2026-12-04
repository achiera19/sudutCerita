@extends('layouts.app')

@section('title', 'Manajemen Data Guru — SudutCerita')
@section('breadcrumb', 'Admin / Manajemen Data Guru')

@section('content')
<div>
    <h1 class="text-2xl font-bold text-[#2A1E1B]">Manajemen Data Guru</h1>
    <p class="text-sm text-[#6F635B]">Daftar Guru Rayon & Guru Umum.</p>
</div>

<div class="bg-[#FAF6EE] border border-[#E5D3AF] rounded-2xl p-4 grid sm:grid-cols-2 gap-3 max-w-xl">
    <select id="filter-status" class="px-3.5 py-2 rounded-xl bg-white border border-[#E5D3AF] text-sm">
        <option value="">Semua Status Akun</option>
        @foreach (['active', 'pending', 'rejected'] as $st)
            <option value="{{ $st }}">{{ ucfirst($st) }}</option>
        @endforeach
    </select>
    <div>
        <button type="button" id="btn-reset-filter" class="px-4 py-2 rounded-xl border border-[#E5D3AF] text-xs font-semibold hover:bg-[#E5D3AF]/40 transition cursor-pointer">Reset Filter</button>
    </div>
</div>

<div class="bg-[#FAF6EE] border border-[#E5D3AF] rounded-3xl p-6">
    <div class="overflow-x-auto">
        <table id="admin-teachers-table" class="w-full text-sm text-left">
            <thead>
                <tr>
                    <th>Nama</th>
                    <th>NIP</th>
                    <th>Mapel / Jabatan</th>
                    <th>Rayon Binaan</th>
                    <th>Status Akun</th>
                </tr>
            </thead>
        </table>
    </div>
</div>
@endsection

@push('scripts')
<script>
$(function () {
    const table = $('#admin-teachers-table').DataTable({
        processing: true,
        serverSide: true,
        ajax: {
            url: @json(route('admin.teachers.index')),
            data: function (d) { d.status = $('#filter-status').val(); }
        },
        columns: [
            { data: 'teacher_name', name: 'teacher_name' },
            { data: 'nip', name: 'nip' },
            { data: 'subject_position', name: 'subject', orderable: false },
            { data: 'rayon_names', name: 'rayon_names', orderable: false, searchable: false },
            { data: 'status_badge', name: 'status_badge', orderable: false, searchable: false }
        ],
        language: {
            search: 'Cari:',
            lengthMenu: 'Tampilkan _MENU_',
            info: 'Menampilkan _START_–_END_ dari _TOTAL_ guru',
            infoEmpty: 'Belum ada data guru',
            emptyTable: 'Belum ada data guru',
            zeroRecords: 'Tidak ada guru yang cocok',
            paginate: { previous: '‹', next: '›' }
        }
    });

    $('#filter-status').on('change', () => table.ajax.reload());
    $('#btn-reset-filter').on('click', () => { $('#filter-status').val(''); table.ajax.reload(); });
});
</script>
@endpush
