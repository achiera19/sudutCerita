@extends('layouts.app')

@section('title', 'Manajemen Aduan Siswa — SudutCerita')
@section('breadcrumb', 'Aduan & Cerita / Daftar')

@section('content')
<div class="flex flex-wrap items-center justify-between gap-4">
    <div>
        <h1 class="text-2xl font-bold text-[#2A1E1B]">
            {{ auth()->user()->isStudent() ? 'Cerita Saya' : 'Manajemen Aduan Siswa' }}
        </h1>
        <p class="text-sm text-[#6F635B] mt-0.5">Cari, filter, dan pantau status seluruh aduan siswa.</p>
    </div>
    <div class="flex flex-wrap items-center gap-2.5">
        @if (auth()->user()->isStudent())
            <a href="{{ route('stories.create') }}" class="px-5 py-2.5 rounded-xl bg-[#790D16] hover:bg-[#5E0A11] text-white text-xs font-semibold">
                + Tulis Cerita
            </a>
        @else
            <a href="{{ route('stories.report.csv', request()->query()) }}" class="px-4 py-2.5 rounded-xl border border-[#E5D3AF] bg-[#FAF6EE] text-xs font-semibold text-[#2A1E1B] hover:bg-[#E5D3AF]/40">
                Export CSV
            </a>
            <a href="{{ route('stories.report.print', request()->query()) }}" class="px-4 py-2.5 rounded-xl bg-[#790D16] hover:bg-[#5E0A11] text-white text-xs font-semibold">
                Print / PDF
            </a>
        @endif
    </div>
</div>

{{-- Native Search & Filter --}}
<form method="GET" action="{{ route('stories.index') }}" class="bg-[#FAF6EE] border border-[#E5D3AF] rounded-2xl p-4 grid sm:grid-cols-4 gap-3">
    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari judul, isi, atau nama siswa..."
           class="px-3.5 py-2 rounded-xl bg-white border border-[#E5D3AF] text-sm focus:outline-none focus:ring-2 focus:ring-[#790D16]">
    <select name="status" class="px-3.5 py-2 rounded-xl bg-white border border-[#E5D3AF] text-sm">
        <option value="">Semua Status</option>
        @foreach (['pending' => 'Menunggu', 'in_review' => 'Ditinjau', 'resolved' => 'Selesai', 'closed' => 'Ditutup'] as $val => $label)
            <option value="{{ $val }}" @selected(request('status') === $val)>{{ $label }}</option>
        @endforeach
    </select>
    <select name="category_id" class="px-3.5 py-2 rounded-xl bg-white border border-[#E5D3AF] text-sm">
        <option value="">Semua Kategori</option>
        @foreach ($categories as $category)
            <option value="{{ $category->id }}" @selected(request('category_id') == $category->id)>{{ $category->name }}</option>
        @endforeach
    </select>
    <div class="flex gap-2">
        <button type="submit" class="flex-1 px-4 py-2 rounded-xl bg-[#790D16] text-white text-xs font-semibold cursor-pointer">Filter</button>
        <a href="{{ route('stories.index') }}" class="px-4 py-2 rounded-xl border border-[#E5D3AF] text-xs font-semibold flex items-center">Reset</a>
    </div>
</form>

{{-- Native DataTable --}}
<div class="bg-[#FAF6EE] border border-[#E5D3AF] rounded-3xl p-6">
    @if ($stories->isEmpty())
        <div class="py-12 text-center bg-[#E5D3AF]/30 rounded-2xl border border-dashed border-[#E5D3AF]">
            <p class="text-sm font-semibold text-[#2A1E1B]">Tidak ada data aduan ditemukan.</p>
            <p class="text-xs text-[#6F635B] mt-1">Coba ubah kata kunci pencarian atau filter status.</p>
        </div>
    @else
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="text-xs uppercase text-[#6F635B] border-b border-[#E5D3AF]">
                    <tr>
                        <th class="pb-3 font-semibold">Judul & Kategori</th>
                        <th class="pb-3 font-semibold">Siswa</th>
                        <th class="pb-3 font-semibold">Konselor</th>
                        <th class="pb-3 font-semibold">Status</th>
                        <th class="pb-3 font-semibold">Tanggal</th>
                        <th class="pb-3 text-right font-semibold">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#E5D3AF]/60">
                    @foreach ($stories as $story)
                        <tr>
                            <td class="py-3.5 pr-4">
                                <p class="font-semibold text-[#2A1E1B]">{{ $story->title }}</p>
                                <p class="text-xs text-[#6F635B]">
                                    {{ $story->category?->name ?? 'Umum' }} · {{ $story->responses_count }} balasan · {{ $story->attachments_count }} lampiran
                                </p>
                            </td>
                            <td class="py-3.5 text-xs text-[#2A1E1B]">
                                @if ($story->is_anonymous && ! auth()->user()->isStudent())
                                    <span class="px-2 py-0.5 rounded bg-[#E5D3AF] font-semibold">Anonim</span>
                                @else
                                    {{ $story->student?->user?->name ?? '-' }}
                                    <span class="block text-[#6F635B]">{{ $story->student?->rayon?->name ?? '' }}</span>
                                @endif
                            </td>
                            <td class="py-3.5 text-xs text-[#6F635B]">{{ $story->counselor?->user?->name ?? 'Belum ditugaskan' }}</td>
                            <td class="py-3.5">
                                <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-[#AEC4D4]/50 text-[#2A1E1B]">
                                    {{ strtoupper(str_replace('_', ' ', $story->status)) }}
                                </span>
                            </td>
                            <td class="py-3.5 text-xs text-[#6F635B]">{{ $story->created_at?->format('d M Y') }}</td>
                            <td class="py-3.5 text-right">
                                <a href="{{ route('stories.show', $story) }}" class="text-xs font-semibold text-[#790D16] hover:underline">Detail →</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="mt-5">
            {{ $stories->links() }}
        </div>
    @endif
</div>
@endsection
