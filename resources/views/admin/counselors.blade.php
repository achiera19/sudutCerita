@extends('layouts.app')

@section('title', 'Manajemen Data Konselor — SudutCerita')
@section('breadcrumb', 'Admin / Manajemen Data Konselor')

@section('content')
<div>
    <h1 class="text-2xl font-bold text-[#2A1E1B]">Manajemen Data Konselor (Guru BK)</h1>
    <p class="text-sm text-[#6F635B]">Daftar konselor, beban kasus, dan ketersediaan.</p>
</div>

<div class="bg-[#FAF6EE] border border-[#E5D3AF] rounded-2xl p-4 grid sm:grid-cols-2 gap-3 max-w-xl">
    <select id="filter-available" class="px-3.5 py-2 rounded-xl bg-white border border-[#E5D3AF] text-sm">
        <option value="">Semua Ketersediaan</option>
        <option value="1">Tersedia</option>
        <option value="0">Tidak Tersedia</option>
    </select>
    <div>
        <button type="button" id="btn-reset-filter" class="px-4 py-2 rounded-xl border border-[#E5D3AF] text-xs font-semibold hover:bg-[#E5D3AF]/40 transition cursor-pointer">Reset Filter</button>
    </div>
</div>

<div class="bg-[#FAF6EE] border border-[#E5D3AF] rounded-3xl p-6">
    <div class="overflow-x-auto">
        <table id="admin-counselors-table" class="w-full text-sm text-left">
            <thead>
                <tr>
                    <th>Nama & NIP</th>
                    <th>Kasus Ditangani</th>
                    <th>Ketersediaan</th>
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
    const table = $('#admin-counselors-table').DataTable({
        processing: true,
        serverSide: true,
        ajax: {
            url: @json(route('admin.counselors.index')),
            data: function (d) { d.is_available = $('#filter-available').val(); }
        },
        columns: [
            { data: 'counselor_info', name: 'counselor_info' },
            { data: 'cases_count', name: 'stories_count', searchable: false },
            { data: 'availability_badge', name: 'is_available', orderable: false, searchable: false },
            { data: 'action', name: 'action', orderable: false, searchable: false, className: 'text-right' }
        ],
        language: {
            search: 'Cari:',
            lengthMenu: 'Tampilkan _MENU_',
            info: 'Menampilkan _START_–_END_ dari _TOTAL_ konselor',
            infoEmpty: 'Belum ada data konselor',
            emptyTable: 'Belum ada data konselor',
            zeroRecords: 'Tidak ada konselor yang cocok',
            paginate: { previous: '‹', next: '›' }
        }
    });

    $('#filter-available').on('change', () => table.ajax.reload());
    $('#btn-reset-filter').on('click', () => { $('#filter-available').val(''); table.ajax.reload(); });
});
</script>
@endpush
