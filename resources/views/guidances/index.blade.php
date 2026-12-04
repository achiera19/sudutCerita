@extends('layouts.app')

@section('title', 'Riwayat Bimbingan Rayon — SudutCerita')
@section('breadcrumb', 'Bimbingan Rayon / Riwayat')

@section('content')
<div class="flex flex-wrap items-center justify-between gap-4">
    <div>
        <h1 class="text-2xl font-bold text-[#2A1E1B]">Riwayat Bimbingan Rayon & Laporan Guru</h1>
        <p class="text-sm text-[#6F635B] mt-0.5">Rekam jejak pembinaan rayon dan rujukan ke Guru BK.</p>
    </div>
    @if (auth()->user()->isRayon() || auth()->user()->isTeacher())
        <a href="{{ route('guidances.create') }}" class="px-5 py-2.5 rounded-xl bg-[#790D16] text-white text-xs font-semibold">
            + Catat Bimbingan / Lapor
        </a>
    @endif
</div>

<div class="bg-[#FAF6EE] border border-[#E5D3AF] rounded-2xl p-4 grid sm:grid-cols-3 gap-3">
    <select id="filter-type" class="px-3.5 py-2 rounded-xl bg-white border border-[#E5D3AF] text-sm">
        <option value="">Semua Tipe</option>
        <option value="rayon_guidance">Bimbingan Rayon</option>
        <option value="student_report">Laporan Murid</option>
    </select>
    <select id="filter-status" class="px-3.5 py-2 rounded-xl bg-white border border-[#E5D3AF] text-sm">
        <option value="">Semua Status</option>
        @foreach (['pending', 'in_review', 'in_progress', 'completed', 'closed'] as $st)
            <option value="{{ $st }}">{{ strtoupper(str_replace('_', ' ', $st)) }}</option>
        @endforeach
    </select>
    <div>
        <button type="button" id="btn-reset-filter" class="px-4 py-2 rounded-xl border border-[#E5D3AF] text-xs font-semibold hover:bg-[#E5D3AF]/40 transition cursor-pointer">Reset Filter</button>
    </div>
</div>

<div class="bg-[#FAF6EE] border border-[#E5D3AF] rounded-3xl p-6">
    <div class="overflow-x-auto">
        <table id="guidances-table" class="w-full text-sm text-left">
            <thead>
                <tr>
                    <th>Siswa</th>
                    <th>Guru</th>
                    <th>Tipe</th>
                    <th>Ringkasan</th>
                    <th>Status</th>
                    @if (auth()->user()->isCounselor())
                        <th class="text-right">Tindak Lanjut BK</th>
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
        { data: 'student_info', name: 'student_info' },
        { data: 'teacher_name', name: 'teacher_name' },
        { data: 'record_type_label', name: 'record_type', orderable: false, searchable: false },
        { data: 'summary_text', name: 'summary_text' },
        { data: 'status_badge', name: 'status', orderable: false, searchable: false },
    ];
    if (isCounselor) {
        columns.push({ data: 'action', name: 'action', orderable: false, searchable: false, className: 'text-right' });
    }

    const table = $('#guidances-table').DataTable({
        processing: true,
        serverSide: true,
        ajax: {
            url: @json(route('guidances.index')),
            data: function (d) {
                d.record_type = $('#filter-type').val();
                d.status = $('#filter-status').val();
            }
        },
        columns: columns,
        language: {
            search: 'Cari:',
            lengthMenu: 'Tampilkan _MENU_',
            info: 'Menampilkan _START_–_END_ dari _TOTAL_ data',
            infoEmpty: 'Belum ada data bimbingan rayon',
            emptyTable: 'Belum ada data bimbingan rayon',
            zeroRecords: 'Tidak ada data yang cocok',
            paginate: { previous: '‹', next: '›' }
        }
    });

    $('#filter-type, #filter-status').on('change', () => table.ajax.reload());
    $('#btn-reset-filter').on('click', () => {
        $('#filter-type').val('');
        $('#filter-status').val('');
        table.ajax.reload();
    });
});
</script>
@endpush
