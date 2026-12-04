@extends('layouts.app')

@section('title', 'Persetujuan Guru — SudutCerita')
@section('breadcrumb', 'Admin / Persetujuan Guru')

@section('content')
<div class="flex flex-wrap items-center justify-between gap-4">
    <div>
        <h1 class="text-2xl font-bold text-[#2A1E1B]">Persetujuan Akun Guru & Konselor</h1>
        <p class="text-sm text-[#6F635B]">Verifikasi pendaftar Guru Rayon, Guru Umum, dan Guru BK sebelum mengaktifkan akun.</p>
    </div>
    <div class="flex gap-2">
        <select id="filter-role" class="px-3.5 py-2 rounded-xl bg-white border border-[#E5D3AF] text-sm">
            <option value="">Semua Peran</option>
            <option value="rayon">Guru Rayon</option>
            <option value="teacher">Guru Umum</option>
            <option value="counselor">Guru BK</option>
        </select>
    </div>
</div>

<div class="bg-[#FAF6EE] border border-[#E5D3AF] rounded-3xl p-6">
    <div class="overflow-x-auto">
        <table id="admin-approvals-table" class="w-full text-sm text-left">
            <thead>
                <tr>
                    <th>Nama & Email</th>
                    <th>Peran</th>
                    <th>NIP / Identifier</th>
                    <th>Token Digunakan</th>
                    <th class="text-right">Keputusan</th>
                </tr>
            </thead>
        </table>
    </div>
</div>
@endsection

@push('scripts')
<script>
$(function () {
    const table = $('#admin-approvals-table').DataTable({
        processing: true,
        serverSide: true,
        ajax: {
            url: @json(route('admin.approvals.index')),
            data: function (d) { d.role = $('#filter-role').val(); }
        },
        columns: [
            { data: 'user_info', name: 'user_info' },
            { data: 'role_badge', name: 'role', orderable: false, searchable: false },
            { data: 'nip_identifier', name: 'identifier', orderable: false },
            { data: 'token_hint', name: 'token_hint', orderable: false, searchable: false },
            { data: 'action', name: 'action', orderable: false, searchable: false, className: 'text-right' }
        ],
        language: {
            search: 'Cari:',
            lengthMenu: 'Tampilkan _MENU_',
            info: 'Menampilkan _START_–_END_ dari _TOTAL_ pengajuan',
            infoEmpty: 'Tidak ada pengajuan akun guru yang menunggu persetujuan',
            emptyTable: 'Tidak ada pengajuan akun guru yang menunggu persetujuan',
            zeroRecords: 'Tidak ada pengajuan yang cocok',
            paginate: { previous: '‹', next: '›' }
        }
    });

    $('#filter-role').on('change', () => table.ajax.reload());
});
</script>
@endpush
