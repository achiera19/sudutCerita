@extends('layouts.app')

@section('title', 'Rekapitulasi Layanan — SudutCerita')
@section('breadcrumb', 'Admin / Rekapitulasi Layanan')

@section('content')
<div class="flex flex-wrap items-center justify-between gap-4">
    <div>
        <h1 class="text-2xl font-bold text-[#790D16]">Rekapitulasi Layanan</h1>
        <p class="text-sm text-[#6F635B] mt-0.5">Pemantauan status layanan konseling, aduan, tindak lanjut, dan bimbingan rayon (hanya baca).</p>
    </div>

    <div class="flex flex-wrap gap-2">
        @if ($tab === 'stories')
            <a href="{{ route('stories.report.csv') }}" class="px-4 py-2 rounded-full border border-[#E5D3AF] bg-[#FAF6EE] text-xs font-semibold hover:bg-[#E5D3AF]/40 transition">Export CSV Aduan</a>
            <a href="{{ route('stories.report.print') }}" class="px-4 py-2 rounded-full bg-[#790D16] text-white text-xs font-semibold hover:bg-[#5E0A11] transition">Print / PDF Aduan</a>
        @elseif ($tab === 'follow_ups')
            <a href="{{ route('follow-ups.report.print') }}" class="px-4 py-2 rounded-full bg-[#790D16] text-white text-xs font-semibold hover:bg-[#5E0A11] transition">Print / PDF Tindak Lanjut</a>
        @elseif ($tab === 'counseling')
            <a href="{{ route('counseling.report.csv') }}" class="px-4 py-2 rounded-full border border-[#E5D3AF] bg-[#FAF6EE] text-xs font-semibold hover:bg-[#E5D3AF]/40 transition">Export CSV Konseling</a>
            <a href="{{ route('counseling.report.print') }}" class="px-4 py-2 rounded-full bg-[#790D16] text-white text-xs font-semibold hover:bg-[#5E0A11] transition">Print / PDF Konseling</a>
        @else
            <a href="{{ route('stories.report.print') }}" class="px-4 py-2 rounded-full bg-[#790D16] text-white text-xs font-semibold hover:bg-[#5E0A11] transition">Print Rekap Aduan</a>
        @endif
    </div>
</div>

{{-- Unified Navigation Tabs --}}
<div class="flex flex-wrap gap-2">
    @foreach ([
        'stories' => 'Keluhan Masuk',
        'follow_ups' => 'Tindak Lanjut',
        'counseling' => 'Jadwal Konseling',
        'guidances' => 'Bimbingan Rayon',
    ] as $key => $label)
        <a href="{{ route('admin.recap.index', ['tab' => $key]) }}"
           class="px-5 py-2.5 rounded-full text-xs font-semibold transition {{ $tab === $key ? 'bg-[#790D16] text-white shadow-sm' : 'bg-[#FAF6EE] border border-[#E5D3AF] text-[#790D16] hover:bg-[#E5D3AF]/40' }}">
            {{ $label }}
        </a>
    @endforeach
</div>

{{-- Status Filter --}}
<div class="bg-[#FAF6EE] border border-[#E5D3AF] rounded-2xl p-4 grid sm:grid-cols-2 gap-3 max-w-xl">
    <select id="filter-status" class="px-3.5 py-2 rounded-xl bg-white border border-[#E5D3AF] text-sm">
        <option value="">Semua Status</option>
        @foreach (['pending', 'in_review', 'in_progress', 'scheduled', 'approved', 'completed', 'resolved', 'closed', 'cancelled'] as $st)
            <option value="{{ $st }}">{{ strtoupper(str_replace('_', ' ', $st)) }}</option>
        @endforeach
    </select>
    <div>
        <button type="button" id="btn-reset-filter" class="px-4 py-2 rounded-xl border border-[#E5D3AF] text-xs font-semibold hover:bg-[#E5D3AF]/40 transition cursor-pointer">Reset Filter</button>
    </div>
</div>

{{-- Read-Only Yajra DataTable per Tab --}}
<div class="bg-[#FAF6EE] border border-[#E5D3AF] rounded-3xl p-6">
    <div class="overflow-x-auto">
        <table id="admin-recap-table" class="w-full text-sm text-left">
            <thead>
                @if ($tab === 'stories')
                    <tr>
                        <th>Judul</th>
                        <th>Siswa</th>
                        <th>Kategori</th>
                        <th>Konselor</th>
                        <th>Status</th>
                        <th class="text-right">Detail</th>
                    </tr>
                @elseif ($tab === 'follow_ups')
                    <tr>
                        <th>Judul Aduan</th>
                        <th>Konselor</th>
                        <th>Tindakan</th>
                        <th>Tanggal</th>
                        <th>Status</th>
                    </tr>
                @elseif ($tab === 'counseling')
                    <tr>
                        <th>Tanggal & Waktu</th>
                        <th>Siswa</th>
                        <th>Konselor</th>
                        <th>Metode / Lokasi</th>
                        <th>Status</th>
                    </tr>
                @else
                    <tr>
                        <th>Siswa</th>
                        <th>Guru</th>
                        <th>Tipe</th>
                        <th>Ringkasan</th>
                        <th>Status</th>
                    </tr>
                @endif
            </thead>
        </table>
    </div>
</div>
@endsection

@push('scripts')
<script>
$(function () {
    const tab = @json($tab);
    let columns = [];

    if (tab === 'stories') {
        columns = [
            { data: 'title', name: 'title' },
            { data: 'student_name', name: 'student_name' },
            { data: 'category_name', name: 'category_name', orderable: false, searchable: false },
            { data: 'counselor_name', name: 'counselor_name', orderable: false, searchable: false },
            { data: 'status_badge', name: 'status', orderable: false, searchable: false },
            { data: 'detail_link', name: 'detail_link', orderable: false, searchable: false, className: 'text-right' }
        ];
    } else if (tab === 'follow_ups') {
        columns = [
            { data: 'story_title', name: 'story_title' },
            { data: 'counselor_name', name: 'counselor_name', orderable: false, searchable: false },
            { data: 'action_taken', name: 'action_taken' },
            { data: 'follow_up_date_fmt', name: 'follow_up_date' },
            { data: 'status_badge', name: 'status', orderable: false, searchable: false }
        ];
    } else if (tab === 'counseling') {
        columns = [
            { data: 'schedule_datetime', name: 'scheduled_date' },
            { data: 'student_name', name: 'student_name' },
            { data: 'counselor_name', name: 'counselor_name', orderable: false, searchable: false },
            { data: 'method_location', name: 'location_or_link', orderable: false },
            { data: 'status_badge', name: 'status', orderable: false, searchable: false }
        ];
    } else {
        columns = [
            { data: 'student_info', name: 'student_info' },
            { data: 'teacher_name', name: 'teacher_name', orderable: false, searchable: false },
            { data: 'record_type', name: 'record_type', orderable: false, searchable: false },
            { data: 'summary', name: 'summary' },
            { data: 'status_badge', name: 'status', orderable: false, searchable: false }
        ];
    }

    const table = $('#admin-recap-table').DataTable({
        processing: true,
        serverSide: true,
        ajax: {
            url: @json(route('admin.recap.index')),
            data: function (d) {
                d.tab = tab;
                d.status = $('#filter-status').val();
            }
        },
        columns: columns,
        language: {
            search: 'Cari:',
            lengthMenu: 'Tampilkan _MENU_',
            info: 'Menampilkan _START_–_END_ dari _TOTAL_ data',
            infoEmpty: 'Belum ada data',
            emptyTable: 'Belum ada data untuk tab ini',
            zeroRecords: 'Tidak ada data yang cocok',
            paginate: { previous: '‹', next: '›' }
        }
    });

    $('#filter-status').on('change', () => table.ajax.reload());
    $('#btn-reset-filter').on('click', () => { $('#filter-status').val(''); table.ajax.reload(); });
});
</script>
@endpush
