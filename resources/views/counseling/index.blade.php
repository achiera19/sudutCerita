@extends('layouts.app')

@section('title', 'Jadwal Konseling — SudutCerita')
@section('breadcrumb', 'Konseling / Riwayat Jadwal')

@section('content')
@php
    $nearestSchedule = $schedules->first();
    $formatTime = fn (?string $t): string => $t ? \Carbon\Carbon::parse($t)->format('H.i') : '--:--';
@endphp

<div class="flex flex-wrap items-center justify-between gap-4">
    <div>
        <h1 class="text-2xl font-bold text-[#2A1E1B]">Jadwal Konseling</h1>
        <p class="text-sm text-[#6F635B] mt-0.5">Pengajuan, konfirmasi, dan realisasi sesi konseling.</p>
    </div>
    @if (auth()->user()->isCounselor() || auth()->user()->isAdmin())
        <div class="flex gap-2.5">
            <a href="{{ route('counseling.report.csv', request()->query()) }}" class="px-4 py-2.5 rounded-xl border border-[#E5D3AF] bg-[#FAF6EE] text-xs font-semibold hover:bg-[#E5D3AF]/40 transition">
                Export CSV
            </a>
            <a href="{{ route('counseling.report.print', request()->query()) }}" class="px-4 py-2.5 rounded-xl bg-[#790D16] hover:bg-[#5E0A11] text-white text-xs font-semibold transition">
                Print / PDF
            </a>
        </div>
    @endif
</div>

{{-- Filter Bar --}}
<form method="GET" action="{{ route('counseling.index') }}" class="bg-[#FAF6EE] border border-[#E5D3AF] rounded-2xl p-4 grid sm:grid-cols-4 gap-3">
    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama siswa/konselor/lokasi..."
           class="px-3.5 py-2 rounded-xl bg-white border border-[#E5D3AF] text-sm">
    <select name="status" class="px-3.5 py-2 rounded-xl bg-white border border-[#E5D3AF] text-sm">
        <option value="">Semua Status</option>
        @foreach (['pending' => 'Menunggu', 'approved' => 'Dikonfirmasi', 'completed' => 'Selesai', 'cancelled' => 'Dibatalkan'] as $st => $label)
            <option value="{{ $st }}" @selected(request('status') === $st)>{{ $label }}</option>
        @endforeach
    </select>
    <select name="method" class="px-3.5 py-2 rounded-xl bg-white border border-[#E5D3AF] text-sm">
        <option value="">Semua Metode</option>
        <option value="offline" @selected(request('method') === 'offline')>Tatap muka (Offline)</option>
        <option value="online" @selected(request('method') === 'online')>Daring (Online)</option>
    </select>
    <div class="flex gap-2">
        <button type="submit" class="flex-1 px-4 py-2 rounded-xl bg-[#790D16] text-white text-xs font-semibold cursor-pointer">Filter</button>
        <a href="{{ route('counseling.index') }}" class="px-4 py-2 rounded-xl border border-[#E5D3AF] text-xs font-semibold flex items-center">Reset</a>
    </div>
</form>

{{-- Main 2-column Layout matching Figma --}}
<div class="grid lg:grid-cols-3 gap-6">
    {{-- Schedule Table --}}
    <div class="lg:col-span-2 bg-[#FAF6EE] border border-[#E5D3AF] rounded-3xl p-6 space-y-4">
        <h2 class="text-lg font-bold text-[#2A1E1B]">{{ auth()->user()->isStudent() ? 'Jadwal saya' : 'Agenda konseling' }}</h2>

        @if ($schedules->isEmpty())
            <div class="py-12 text-center bg-[#E5D3AF]/30 rounded-2xl border border-dashed border-[#E5D3AF]">
                <p class="text-sm font-semibold text-[#2A1E1B]">Belum ada jadwal konseling.</p>
                <p class="text-xs text-[#6F635B] mt-1">Gunakan form di bawah untuk membuat atau mengajukan jadwal baru.</p>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="text-xs uppercase text-[#6F635B] border-b border-[#E5D3AF]">
                        <tr>
                            <th class="pb-3 font-semibold">Tanggal & Waktu</th>
                            @if (! auth()->user()->isStudent())
                                <th class="pb-3 font-semibold">Siswa</th>
                            @endif
                            <th class="pb-3 font-semibold">Metode / Lokasi</th>
                            <th class="pb-3 font-semibold">Status</th>
                            @if (auth()->user()->isCounselor())
                                <th class="pb-3 text-right font-semibold">Ubah Status</th>
                            @endif
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#E5D3AF]/60">
                        @foreach ($schedules as $s)
                            <tr>
                                <td class="py-3.5 text-xs">
                                    <span class="font-semibold text-[#2A1E1B]">{{ $s->scheduled_date?->translatedFormat('d M Y') ?? '-' }}</span>
                                    <span class="block text-[#6F635B] mt-0.5">{{ $formatTime($s->start_time) }}–{{ $formatTime($s->end_time) }} WIB</span>
                                </td>
                                @if (! auth()->user()->isStudent())
                                    <td class="py-3.5 text-xs font-semibold text-[#2A1E1B]">{{ $s->student?->user?->name ?? '-' }}</td>
                                @endif
                                <td class="py-3.5 text-xs text-[#6F635B]">
                                    <span class="font-medium text-[#2A1E1B]">{{ $s->method === 'online' ? 'Daring' : 'Tatap muka' }}</span>
                                    <span class="block">{{ $s->location_or_link ?: 'Ruang BK' }}</span>
                                </td>
                                <td class="py-3.5">
                                    @php
                                        $badgeColor = match($s->status) {
                                            'approved' => 'bg-[#AEC4D4]/60 text-[#2A1E1B]',
                                            'completed' => 'bg-[#E5D3AF] text-[#2A1E1B]',
                                            'cancelled' => 'bg-[#790D16]/15 text-[#790D16]',
                                            default => 'bg-[#E5D3AF]/70 text-[#2A1E1B]',
                                        };
                                        $statusLabel = match($s->status) {
                                            'approved' => 'Dikonfirmasi',
                                            'completed' => 'Selesai',
                                            'cancelled' => 'Dibatalkan',
                                            default => 'Menunggu',
                                        };
                                    @endphp
                                    <span class="px-2.5 py-1 rounded-full text-xs font-semibold {{ $badgeColor }}">
                                        {{ $statusLabel }}
                                    </span>
                                </td>
                                @if (auth()->user()->isCounselor())
                                    <td class="py-3.5 text-right">
                                        <form method="POST" action="{{ route('counseling.status', $s) }}" class="inline-flex gap-1.5">
                                            @csrf @method('PATCH')
                                            <select name="status" class="px-2 py-1 rounded-lg bg-white border border-[#E5D3AF] text-xs">
                                                @foreach (['pending' => 'Menunggu', 'approved' => 'Dikonfirmasi', 'completed' => 'Selesai', 'cancelled' => 'Dibatalkan'] as $st => $label)
                                                    <option value="{{ $st }}" @selected($s->status === $st)>{{ $label }}</option>
                                                @endforeach
                                            </select>
                                            <button type="submit" class="px-2.5 py-1 rounded-lg bg-[#790D16] text-white text-xs font-semibold cursor-pointer">Simpan</button>
                                        </form>
                                    </td>
                                @endif
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="mt-4">{{ $schedules->links() }}</div>
        @endif
    </div>

    {{-- Detail Jadwal Card --}}
    <div class="bg-[#FAF6EE] border border-[#E5D3AF] rounded-3xl p-6 space-y-5">
        <h2 class="text-lg font-bold text-[#2A1E1B]">Detail jadwal</h2>
        @if ($nearestSchedule)
            <span class="inline-block px-3 py-1 rounded-full bg-[#AEC4D4]/60 text-xs font-semibold text-[#2A1E1B]">
                {{ $nearestSchedule->scheduled_date?->translatedFormat('d M') }} · Jadwal terbaru
            </span>
            <dl class="space-y-3 text-xs">
                <div class="flex justify-between gap-3 border-b border-[#E5D3AF]/60 pb-2">
                    <dt class="text-[#6F635B]">Pendamping</dt>
                    <dd class="font-semibold text-[#2A1E1B] text-right">{{ $nearestSchedule->counselor?->user?->name ?? 'Guru BK' }}</dd>
                </div>
                <div class="flex justify-between gap-3 border-b border-[#E5D3AF]/60 pb-2">
                    <dt class="text-[#6F635B]">Siswa</dt>
                    <dd class="font-semibold text-[#2A1E1B] text-right">{{ $nearestSchedule->student?->user?->name ?? '-' }}</dd>
                </div>
                <div class="flex justify-between gap-3 border-b border-[#E5D3AF]/60 pb-2">
                    <dt class="text-[#6F635B]">Waktu</dt>
                    <dd class="font-semibold text-[#2A1E1B] text-right">{{ $formatTime($nearestSchedule->start_time) }}–{{ $formatTime($nearestSchedule->end_time) }} WIB</dd>
                </div>
                <div class="flex justify-between gap-3 border-b border-[#E5D3AF]/60 pb-2">
                    <dt class="text-[#6F635B]">Metode</dt>
                    <dd class="font-semibold text-[#2A1E1B] text-right">{{ $nearestSchedule->method === 'online' ? 'Daring (Online)' : 'Tatap muka' }}</dd>
                </div>
                <div class="flex justify-between gap-3">
                    <dt class="text-[#6F635B]">Lokasi / Tautan</dt>
                    <dd class="font-semibold text-[#2A1E1B] text-right break-all">{{ $nearestSchedule->location_or_link ?: 'Ruang BK' }}</dd>
                </div>
            </dl>
        @else
            <div class="py-10 text-center bg-[#E5D3AF]/30 rounded-2xl border border-dashed border-[#E5D3AF]">
                <p class="text-xs text-[#6F635B]">Belum ada jadwal untuk ditampilkan.</p>
            </div>
        @endif
    </div>
</div>

{{-- Form Ajukan / Buat Jadwal --}}
@if (auth()->user()->isStudent() || auth()->user()->isCounselor())
<form method="POST" action="{{ route('counseling.store') }}" class="bg-[#FAF6EE] border border-[#E5D3AF] rounded-3xl p-6 space-y-5">
    @csrf
    <h2 class="text-lg font-bold text-[#2A1E1B]">{{ auth()->user()->isStudent() ? 'Ajukan Jadwal Konseling Baru' : 'Buat Jadwal Konseling' }}</h2>

    <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-4">
        @if (! auth()->user()->isStudent())
            <div>
                <label class="block text-xs font-semibold text-[#2A1E1B] mb-1.5">Siswa <span class="text-[#790D16]">*</span></label>
                <select name="student_id" required class="w-full px-3.5 py-2.5 rounded-xl bg-white border border-[#E5D3AF] text-sm">
                    <option value="">Pilih Siswa</option>
                    @foreach ($students as $st)
                        <option value="{{ $st->id }}">{{ $st->user?->name }} ({{ $st->nis }})</option>
                    @endforeach
                </select>
            </div>
        @endif

        @if (! auth()->user()->isCounselor())
            <div>
                <label class="block text-xs font-semibold text-[#2A1E1B] mb-1.5">Konselor (Guru BK) <span class="text-[#790D16]">*</span></label>
                <select name="counselor_id" required class="w-full px-3.5 py-2.5 rounded-xl bg-white border border-[#E5D3AF] text-sm">
                    <option value="">Pilih Konselor</option>
                    @foreach ($counselors as $c)
                        <option value="{{ $c->id }}">{{ $c->user?->name }}</option>
                    @endforeach
                </select>
            </div>
        @endif

        <div>
            <label class="block text-xs font-semibold text-[#2A1E1B] mb-1.5">Tanggal <span class="text-[#790D16]">*</span></label>
            <input type="date" name="scheduled_date" required class="w-full px-3.5 py-2.5 rounded-xl bg-white border border-[#E5D3AF] text-sm">
        </div>

        <div>
            <label class="block text-xs font-semibold text-[#2A1E1B] mb-1.5">Waktu Mulai <span class="text-[#790D16]">*</span></label>
            <input type="time" name="start_time" required class="w-full px-3.5 py-2.5 rounded-xl bg-white border border-[#E5D3AF] text-sm">
        </div>

        <div>
            <label class="block text-xs font-semibold text-[#2A1E1B] mb-1.5">Waktu Selesai <span class="text-[#790D16]">*</span></label>
            <input type="time" name="end_time" required class="w-full px-3.5 py-2.5 rounded-xl bg-white border border-[#E5D3AF] text-sm">
        </div>

        <div>
            <label class="block text-xs font-semibold text-[#2A1E1B] mb-1.5">Metode <span class="text-[#790D16]">*</span></label>
            <select name="method" required class="w-full px-3.5 py-2.5 rounded-xl bg-white border border-[#E5D3AF] text-sm">
                <option value="offline">Tatap Muka (Offline)</option>
                <option value="online">Daring (Online)</option>
            </select>
        </div>

        <div>
            <label class="block text-xs font-semibold text-[#2A1E1B] mb-1.5">Lokasi atau Tautan</label>
            <input type="text" name="location_or_link" placeholder="Contoh: Ruang BK / Link Meet" class="w-full px-3.5 py-2.5 rounded-xl bg-white border border-[#E5D3AF] text-sm">
        </div>
    </div>

    <div>
        <button type="submit" class="px-6 py-3 rounded-full bg-[#790D16] hover:bg-[#5E0A11] text-white text-sm font-semibold cursor-pointer transition">
            Simpan Jadwal
        </button>
    </div>
</form>
@endif
@endsection
