@extends('layouts.app')

@section('title', 'Manajemen Aduan Siswa — SudutCerita')
@section('breadcrumb', 'Aduan & Cerita / Daftar')

@section('content')
<div class="flex flex-wrap items-center justify-between gap-4">
    <div>
        <h1 class="text-2xl font-bold text-[#2A1E1B]">
            @if (auth()->user()->isStudent())
                Cerita Saya
            @elseif (auth()->user()->isRayon())
                Cerita Siswa Rayon
            @else
                Manajemen Aduan Siswa
            @endif
        </h1>
        <p class="text-sm text-[#6F635B] mt-0.5">
            {{ auth()->user()->isRayon() ? 'Pantau cerita non-anonim yang ditulis siswa rayon binaan Anda ke Guru BK.' : 'Cari, filter, dan pantau status seluruh aduan siswa.' }}
        </p>
    </div>
    <div class="flex flex-wrap items-center gap-2.5">
        @if (auth()->user()->isStudent())
            <a href="{{ route('stories.create') }}" class="px-5 py-2.5 rounded-xl bg-[#790D16] hover:bg-[#5E0A11] text-white text-xs font-semibold">
                + Tulis Cerita
            </a>
        @elseif (auth()->user()->isCounselor() || auth()->user()->isAdmin())
            <a href="{{ route('stories.report.csv', request()->query()) }}" class="px-4 py-2.5 rounded-xl border border-[#E5D3AF] bg-[#FAF6EE] text-xs font-semibold text-[#2A1E1B] hover:bg-[#E5D3AF]/40">
                Export CSV
            </a>
            <a href="{{ route('stories.report.print', request()->query()) }}" class="px-4 py-2.5 rounded-xl bg-[#790D16] hover:bg-[#5E0A11] text-white text-xs font-semibold">
                Print / PDF
            </a>
        @endif
    </div>
</div>

{{-- Filter Bar --}}
<div class="bg-[#FAF6EE] border border-[#E5D3AF] rounded-2xl p-4 grid sm:grid-cols-3 gap-3">
    <select id="filter-status" class="px-3.5 py-2 rounded-xl bg-white border border-[#E5D3AF] text-sm">
        <option value="">Semua Status</option>
        @foreach (['pending' => 'Menunggu', 'in_review' => 'Ditinjau', 'resolved' => 'Selesai', 'closed' => 'Ditutup'] as $val => $label)
            <option value="{{ $val }}">{{ $label }}</option>
        @endforeach
    </select>
    <select id="filter-category" class="px-3.5 py-2 rounded-xl bg-white border border-[#E5D3AF] text-sm">
        <option value="">Semua Kategori</option>
        @foreach ($categories as $cat)
            <option value="{{ $cat->id }}">{{ $cat->name }}</option>
        @endforeach
    </select>
    <div class="flex gap-2">
        <button type="button" id="btn-reset-filter" class="px-4 py-2 rounded-xl border border-[#E5D3AF] text-xs font-semibold hover:bg-[#E5D3AF]/40 transition cursor-pointer">Reset Filter</button>
    </div>
</div>

{{-- Yajra DataTable --}}
<div class="bg-[#FAF6EE] border border-[#E5D3AF] rounded-3xl p-6">
    <div class="overflow-x-auto">
        <table id="stories-table" class="w-full text-sm text-left">
            <thead>
                <tr>
                    <th>Judul</th>
                    <th>Siswa</th>
                    <th>Kategori</th>
                    <th>Tanggal</th>
                    <th>Status</th>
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
    const table = $('#stories-table').DataTable({
        processing: true,
        serverSide: true,
        ajax: {
            url: @json(route('stories.index')),
            data: function (d) {
                d.status = $('#filter-status').val();
                d.category_id = $('#filter-category').val();
            }
        },
        columns: [
            { data: 'story_title', name: 'story_title' },
            { data: 'student_name', name: 'student_name' },
            { data: 'category_name', name: 'category_name', orderable: false, searchable: false },
            { data: 'created_date', name: 'created_date' },
            { data: 'status_badge', name: 'status', orderable: false, searchable: false },
            { data: 'action', name: 'action', orderable: false, searchable: false, className: 'text-right' }
        ],
        order: [[3, 'desc']],
        language: {
            search: 'Cari:',
            lengthMenu: 'Tampilkan _MENU_',
            info: 'Menampilkan _START_–_END_ dari _TOTAL_ cerita',
            infoEmpty: 'Belum ada data cerita',
            emptyTable: 'Belum ada data cerita yang sesuai',
            zeroRecords: 'Tidak ada cerita yang cocok',
            paginate: { previous: '‹', next: '›' }
        }
    });

    $('#filter-status, #filter-category').on('change', () => table.ajax.reload());
    $('#btn-reset-filter').on('click', () => {
        $('#filter-status').val('');
        $('#filter-category').val('');
        table.ajax.reload();
    });
});
</script>
@endpush
