@extends('layouts.app')

@section('title', 'Riwayat Tindak Lanjut Aduan — SudutCerita')
@section('breadcrumb', 'Tindak Lanjut / Riwayat')

@section('content')
<div class="flex flex-wrap items-center justify-between gap-4">
    <div>
        <h1 class="text-2xl font-bold text-[#2A1E1B]">Riwayat Tindak Lanjut Aduan</h1>
        <p class="text-sm text-[#6F635B] mt-0.5">Daftar tindakan dan penyelesaian kasus aduan siswa.</p>
    </div>
    <a href="{{ route('follow-ups.report.print', request()->query()) }}" class="px-4 py-2.5 rounded-xl bg-[#790D16] text-white text-xs font-semibold">
        Print / PDF Laporan Kasus
    </a>
</div>

<div class="bg-[#FAF6EE] border border-[#E5D3AF] rounded-2xl p-4 grid sm:grid-cols-2 gap-3 max-w-xl">
    <select id="filter-status" class="px-3.5 py-2 rounded-xl bg-white border border-[#E5D3AF] text-sm">
        <option value="">Semua Status</option>
        @foreach (['scheduled', 'completed', 'cancelled'] as $st)
            <option value="{{ $st }}">{{ ucfirst($st) }}</option>
        @endforeach
    </select>
    <div>
        <button type="button" id="btn-reset-filter" class="px-4 py-2 rounded-xl border border-[#E5D3AF] text-xs font-semibold hover:bg-[#E5D3AF]/40 transition cursor-pointer">Reset Filter</button>
    </div>
</div>

<div class="bg-[#FAF6EE] border border-[#E5D3AF] rounded-3xl p-6">
    <div class="overflow-x-auto">
        <table id="followups-table" class="w-full text-sm text-left">
            <thead>
                <tr>
                    <th>Judul Aduan</th>
                    <th>Konselor</th>
                    <th>Tindakan</th>
                    <th>Tanggal</th>
                    <th>Status</th>
                    @if (auth()->user()->isCounselor())
                        <th class="text-right">Aksi</th>
                    @endif
                </tr>
            </thead>
        </table>
    </div>
</div>
@endsection

@push('scripts')
<script>
$(function () {
    const isCounselor = @json(auth()->user()->isCounselor());
    const columns = [
        { data: 'story_title', name: 'story_title' },
        { data: 'counselor_name', name: 'counselor_name', orderable: false, searchable: false },
        { data: 'action_taken_text', name: 'action_taken_text' },
        { data: 'follow_up_date_fmt', name: 'follow_up_date' },
        { data: 'status_badge', name: 'status', orderable: false, searchable: false },
    ];
    if (isCounselor) {
        columns.push({ data: 'action', name: 'action', orderable: false, searchable: false, className: 'text-right' });
    }

    const table = $('#followups-table').DataTable({
        processing: true,
        serverSide: true,
        ajax: {
            url: @json(route('follow-ups.index')),
            data: function (d) { d.status = $('#filter-status').val(); }
        },
        columns: columns,
        order: [[3, 'desc']],
        language: {
            search: 'Cari:',
            lengthMenu: 'Tampilkan _MENU_',
            info: 'Menampilkan _START_–_END_ dari _TOTAL_ data',
            infoEmpty: 'Belum ada riwayat tindak lanjut aduan',
            emptyTable: 'Belum ada riwayat tindak lanjut aduan',
            zeroRecords: 'Tidak ada data yang cocok',
            paginate: { previous: '‹', next: '›' }
        }
    });

    $('#filter-status').on('change', () => table.ajax.reload());
    $('#btn-reset-filter').on('click', () => { $('#filter-status').val(''); table.ajax.reload(); });
});
</script>
@endpush
