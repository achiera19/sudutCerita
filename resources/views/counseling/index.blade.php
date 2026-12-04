@extends('layouts.app')

@section('title', 'Jadwal Konseling — SudutCerita')
@section('breadcrumb', 'Konseling / Riwayat Jadwal')

@section('content')
<div class="flex flex-wrap items-center justify-between gap-4">
    <div>
        <h1 class="text-2xl font-bold text-[#2A1E1B]">Jadwal Konseling</h1>
        <p class="text-sm text-[#6F635B] mt-0.5">Pengajuan, konfirmasi, dan pemantauan jadwal konseling.</p>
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

@if (session('conflict_warning'))
    <div class="p-4 rounded-2xl bg-[#790D16]/10 border border-[#790D16]/40 text-sm font-semibold text-[#790D16]">
        ⚠ {{ session('conflict_warning') }}
    </div>
@endif

{{-- Filter Bar --}}
<div class="bg-[#FAF6EE] border border-[#E5D3AF] rounded-2xl p-4 grid sm:grid-cols-3 gap-3">
    <select id="filter-status" class="px-3.5 py-2 rounded-xl bg-white border border-[#E5D3AF] text-sm">
        <option value="">Semua Status</option>
        @foreach (['pending' => 'Menunggu', 'approved' => 'Dikonfirmasi', 'completed' => 'Selesai', 'cancelled' => 'Dibatalkan'] as $st => $label)
            <option value="{{ $st }}">{{ $label }}</option>
        @endforeach
    </select>
    <select id="filter-method" class="px-3.5 py-2 rounded-xl bg-white border border-[#E5D3AF] text-sm">
        <option value="">Semua Metode</option>
        <option value="offline">Tatap muka (Offline)</option>
        <option value="online">Daring (Online)</option>
    </select>
    <div class="flex gap-2">
        <button type="button" id="btn-reset-filter" class="px-4 py-2 rounded-xl border border-[#E5D3AF] text-xs font-semibold hover:bg-[#E5D3AF]/40 transition cursor-pointer">Reset Filter</button>
    </div>
</div>

{{-- Main 2-column Layout: Yajra DataTable + Kalender Jadwal Konselor --}}
<div class="grid lg:grid-cols-3 gap-6 items-start">
    {{-- Schedule Yajra DataTable --}}
    <div class="lg:col-span-2 bg-[#FAF6EE] border border-[#E5D3AF] rounded-3xl p-6 space-y-4">
        <h2 class="text-lg font-bold text-[#2A1E1B]">{{ auth()->user()->isStudent() ? 'Jadwal saya' : 'Agenda konseling' }}</h2>

        <div class="overflow-x-auto">
            <table id="counseling-table" class="w-full text-sm text-left">
                <thead>
                    <tr>
                        <th>Tanggal & Waktu</th>
                        @if (! auth()->user()->isStudent())
                            <th>Siswa</th>
                        @else
                            <th>Konselor</th>
                        @endif
                        <th>Metode / Lokasi</th>
                        <th>Status</th>
                        @if (auth()->user()->isCounselor() || auth()->user()->isStudent())
                            <th class="text-right">Konfirmasi / Status</th>
                        @endif
                    </tr>
                </thead>
            </table>
        </div>
    </div>

    {{-- Kalender Jadwal Konselor --}}
    <div class="bg-[#FAF6EE] border border-[#E5D3AF] rounded-3xl p-6 space-y-4">
        <div>
            <h2 class="text-lg font-bold text-[#2A1E1B]">Kalender Jadwal Konselor</h2>
            <p class="text-xs text-[#6F635B] mt-0.5">Pilih tanggal untuk melihat jam konselor yang sudah terisi.</p>
        </div>

        @if (! auth()->user()->isCounselor())
            <div>
                <label class="block text-xs font-semibold text-[#2A1E1B] mb-1">Filter Konselor</label>
                <select id="calendar-counselor-id" class="w-full px-3 py-2 rounded-xl bg-white border border-[#E5D3AF] text-xs">
                    <option value="">Semua Konselor</option>
                    @foreach ($counselors as $c)
                        <option value="{{ $c->id }}">{{ $c->user?->name }}</option>
                    @endforeach
                </select>
            </div>
        @endif

        {{-- Month Switcher --}}
        <div class="flex items-center justify-between bg-white border border-[#E5D3AF] rounded-2xl px-3 py-2">
            <button type="button" id="cal-prev" class="px-2.5 py-1 rounded-lg hover:bg-[#E5D3AF]/40 text-sm font-bold text-[#790D16] cursor-pointer">‹</button>
            <span id="cal-month-label" class="text-xs font-bold text-[#2A1E1B]"></span>
            <button type="button" id="cal-next" class="px-2.5 py-1 rounded-lg hover:bg-[#E5D3AF]/40 text-sm font-bold text-[#790D16] cursor-pointer">›</button>
        </div>

        {{-- Calendar Grid --}}
        <div>
            <div class="grid grid-cols-7 gap-1 text-center text-[11px] font-semibold text-[#6F635B] mb-1.5">
                <span>Min</span><span>Sen</span><span>Sel</span><span>Rab</span><span>Kam</span><span>Jum</span><span>Sab</span>
            </div>
            <div id="cal-days" class="grid grid-cols-7 gap-1 text-center text-xs"></div>
        </div>

        {{-- Booked Slots on Selected Date --}}
        <div class="pt-3 border-t border-[#E5D3AF] space-y-2.5">
            <div class="flex items-center justify-between">
                <span class="text-xs font-bold text-[#2A1E1B]">Jadwal pada <span id="cal-selected-label" class="text-[#790D16]"></span></span>
                <span class="text-[11px] text-[#6F635B]">● = Ada jadwal</span>
            </div>
            <div id="cal-slots-list" class="space-y-2 max-h-64 overflow-y-auto">
                <p class="text-xs text-[#6F635B] py-3 text-center">Memuat jadwal...</p>
            </div>
        </div>
    </div>
</div>

{{-- Form Ajukan / Buat Jadwal --}}
@if (auth()->user()->isStudent() || auth()->user()->isCounselor())
<form method="POST" action="{{ route('counseling.store') }}" class="bg-[#FAF6EE] border border-[#E5D3AF] rounded-3xl p-6 space-y-5">
    @csrf
    <h2 class="text-lg font-bold text-[#2A1E1B]">{{ auth()->user()->isStudent() ? 'Ajukan Jadwal Konseling Baru' : 'Buat Jadwal Konseling' }}</h2>

    <div id="live-conflict-alert" class="hidden p-3.5 rounded-2xl bg-[#790D16]/10 border border-[#790D16]/40 text-xs font-semibold text-[#790D16]">
        ⚠ Perhatian: Jam yang Anda pilih bertabrakan dengan jadwal konselor yang sudah ada pada tanggal tersebut.
    </div>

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
                <select id="form-counselor-id" name="counselor_id" required class="w-full px-3.5 py-2.5 rounded-xl bg-white border border-[#E5D3AF] text-sm">
                    <option value="">Pilih Konselor</option>
                    @foreach ($counselors as $c)
                        <option value="{{ $c->id }}">{{ $c->user?->name }}</option>
                    @endforeach
                </select>
            </div>
        @endif

        <div>
            <label class="block text-xs font-semibold text-[#2A1E1B] mb-1.5">Tanggal <span class="text-[#790D16]">*</span></label>
            <input id="form-scheduled-date" type="date" name="scheduled_date" value="{{ now()->format('Y-m-d') }}" required class="w-full px-3.5 py-2.5 rounded-xl bg-white border border-[#E5D3AF] text-sm">
        </div>

        <div>
            <label class="block text-xs font-semibold text-[#2A1E1B] mb-1.5">Waktu Mulai <span class="text-[#790D16]">*</span></label>
            <input id="form-start-time" type="time" name="start_time" required class="w-full px-3.5 py-2.5 rounded-xl bg-white border border-[#E5D3AF] text-sm">
        </div>

        <div>
            <label class="block text-xs font-semibold text-[#2A1E1B] mb-1.5">Waktu Selesai <span class="text-[#790D16]">*</span></label>
            <input id="form-end-time" type="time" name="end_time" required class="w-full px-3.5 py-2.5 rounded-xl bg-white border border-[#E5D3AF] text-sm">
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

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    // ── 1. Kalender Jadwal Konselor (Vanilla JS + fetch, selalu render semua tanggal) ──
    const monthNames = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
    let currentMonth = new Date();
    currentMonth.setDate(1);
    let selectedDate = @json(now()->format('Y-m-d'));
    let currentDaySlots = [];

    const monthLabelEl = document.getElementById('cal-month-label');
    const selectedLabelEl = document.getElementById('cal-selected-label');
    const daysContainer = document.getElementById('cal-days');
    const slotsContainer = document.getElementById('cal-slots-list');
    const calCounselorEl = document.getElementById('calendar-counselor-id');
    const formCounselorEl = document.getElementById('form-counselor-id');
    const formDateEl = document.getElementById('form-scheduled-date');
    const formStartEl = document.getElementById('form-start-time');
    const formEndEl = document.getElementById('form-end-time');
    const conflictAlertEl = document.getElementById('live-conflict-alert');

    function pad(n) { return String(n).padStart(2, '0'); }
    function formatYM(d) { return d.getFullYear() + '-' + pad(d.getMonth() + 1); }

    function renderCalendarDays(bookedDates) {
        if (!daysContainer) return;
        const year = currentMonth.getFullYear();
        const month = currentMonth.getMonth();
        const firstDay = new Date(year, month, 1).getDay();
        const daysInMonth = new Date(year, month + 1, 0).getDate();
        const bookedSet = new Set(bookedDates || []);

        const [selYear, selMonth, selDay] = selectedDate.split('-');
        monthLabelEl.textContent = monthNames[month] + ' ' + year;
        selectedLabelEl.textContent = `${Number(selDay)} ${monthNames[Number(selMonth) - 1]} ${selYear}`;
        daysContainer.innerHTML = '';

        for (let i = 0; i < firstDay; i++) {
            daysContainer.appendChild(document.createElement('span'));
        }

        for (let day = 1; day <= daysInMonth; day++) {
            const dateStr = year + '-' + pad(month + 1) + '-' + pad(day);
            const isSelected = dateStr === selectedDate;
            const hasBooking = bookedSet.has(dateStr);

            const btn = document.createElement('button');
            btn.type = 'button';
            btn.className = 'py-1.5 rounded-xl transition cursor-pointer ' + (
                isSelected
                    ? 'bg-[#790D16] text-white font-bold'
                    : 'bg-white hover:bg-[#E5D3AF]/50 text-[#2A1E1B] border border-[#E5D3AF]/70'
            );

            const dot = hasBooking
                ? `<span class="block w-1.5 h-1.5 rounded-full mx-auto mt-0.5 ${isSelected ? 'bg-white' : 'bg-[#790D16]'}"></span>`
                : '<span class="block w-1.5 h-1.5 mx-auto mt-0.5"></span>';

            btn.innerHTML = `${day}${dot}`;
            btn.addEventListener('click', function () {
                selectedDate = dateStr;
                if (formDateEl) formDateEl.value = dateStr;
                loadCalendar();
            });
            daysContainer.appendChild(btn);
        }
    }

    function renderSlots(slots) {
        if (!slotsContainer) return;
        slotsContainer.innerHTML = '';
        if (!slots.length) {
            slotsContainer.innerHTML = '<div class="py-4 text-center bg-[#E5D3AF]/25 rounded-2xl border border-dashed border-[#E5D3AF] text-xs text-[#6F635B]">Tidak ada jadwal konselor pada tanggal ini.</div>';
            return;
        }
        slots.forEach(s => {
            const badge = s.status === 'Dikonfirmasi'
                ? 'bg-[#AEC4D4]/60 text-[#2A1E1B]'
                : 'bg-[#E5D3AF]/70 text-[#2A1E1B]';
            const card = document.createElement('div');
            card.className = 'p-3 rounded-2xl bg-white border border-[#E5D3AF] text-xs space-y-1';
            card.innerHTML = `
                <div class="flex items-center justify-between gap-2">
                    <span class="font-bold text-[#790D16]">${s.time_range}</span>
                    <span class="px-2 py-0.5 rounded-full text-[10px] font-semibold ${badge}">${s.status}</span>
                </div>
                <p class="font-semibold text-[#2A1E1B]">${s.student_label}</p>
                <p class="text-[#6F635B]">Konselor: ${s.counselor_name} · ${s.method}</p>
            `;
            slotsContainer.appendChild(card);
        });
    }

    function checkLiveConflict() {
        if (!conflictAlertEl || !formDateEl || !formStartEl || !formEndEl) return;
        const formCounselor = formCounselorEl ? formCounselorEl.value : '';
        const formDate = formDateEl.value;
        const start = formStartEl.value;
        const end = formEndEl.value;

        if (!formDate || !start || !end || formDate !== selectedDate) {
            conflictAlertEl.classList.add('hidden');
            return;
        }

        const conflict = currentDaySlots.some(s => {
            if (formCounselor && String(s.counselor_id) !== String(formCounselor)) {
                return false;
            }
            return start < s.end_time && end > s.start_time;
        });

        conflictAlertEl.classList.toggle('hidden', !conflict);
    }

    function loadCalendar() {
        // Render tanggal langsung agar kalender tidak pernah kosong
        renderCalendarDays([]);

        const params = new URLSearchParams({
            month: formatYM(currentMonth),
            date: selectedDate,
            counselor_id: calCounselorEl ? calCounselorEl.value : ''
        });

        fetch(@json(route('counseling.calendar-slots')) + '?' + params.toString(), {
            headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
        })
            .then(r => {
                if (!r.ok) throw new Error('HTTP ' + r.status);
                return r.json();
            })
            .then(res => {
                renderCalendarDays(res.booked_dates || []);
                currentDaySlots = res.slots || [];
                renderSlots(currentDaySlots);
                checkLiveConflict();
            })
            .catch(() => {
                currentDaySlots = [];
                if (slotsContainer) {
                    slotsContainer.innerHTML = '<div class="py-4 text-center bg-[#E5D3AF]/25 rounded-2xl border border-dashed border-[#E5D3AF] text-xs text-[#6F635B]">Gagal memuat slot jadwal. Silakan muat ulang halaman.</div>';
                }
            });
    }

    document.getElementById('cal-prev')?.addEventListener('click', () => {
        currentMonth.setMonth(currentMonth.getMonth() - 1);
        loadCalendar();
    });
    document.getElementById('cal-next')?.addEventListener('click', () => {
        currentMonth.setMonth(currentMonth.getMonth() + 1);
        loadCalendar();
    });
    calCounselorEl?.addEventListener('change', loadCalendar);
    formCounselorEl?.addEventListener('change', function () {
        if (calCounselorEl) calCounselorEl.value = this.value;
        loadCalendar();
    });
    formDateEl?.addEventListener('change', function () {
        if (this.value) {
            selectedDate = this.value;
            const parts = selectedDate.split('-');
            currentMonth = new Date(Number(parts[0]), Number(parts[1]) - 1, 1);
            loadCalendar();
        }
    });
    formStartEl?.addEventListener('change', checkLiveConflict);
    formStartEl?.addEventListener('input', checkLiveConflict);
    formEndEl?.addEventListener('change', checkLiveConflict);
    formEndEl?.addEventListener('input', checkLiveConflict);

    loadCalendar();

    // ── 2. Yajra DataTables Jadwal Konseling ──
    if (window.jQuery && $.fn.DataTable) {
        const isStudent = @json(auth()->user()->isStudent());
        const hasActionCol = @json(auth()->user()->isCounselor() || auth()->user()->isStudent());

        const columns = [
            { data: 'schedule_datetime', name: 'schedule_datetime' },
            isStudent
                ? { data: 'counselor_name', name: 'counselor_name' }
                : { data: 'student_name', name: 'student_name' },
            { data: 'method_location', name: 'method_location' },
            { data: 'status_badge', name: 'status', orderable: false, searchable: false },
        ];
        if (hasActionCol) {
            columns.push({ data: 'action', name: 'action', orderable: false, searchable: false, className: 'text-right' });
        }

        const table = $('#counseling-table').DataTable({
            processing: true,
            serverSide: true,
            ajax: {
                url: @json(route('counseling.index')),
                data: function (d) {
                    d.status = $('#filter-status').val();
                    d.method = $('#filter-method').val();
                }
            },
            columns: columns,
            order: [[0, 'desc']],
            language: {
                search: 'Cari:',
                lengthMenu: 'Tampilkan _MENU_',
                info: 'Menampilkan _START_–_END_ dari _TOTAL_ jadwal',
                infoEmpty: 'Belum ada jadwal konseling',
                emptyTable: 'Belum ada jadwal konseling',
                zeroRecords: 'Tidak ada jadwal yang cocok',
                paginate: { previous: '‹', next: '›' }
            }
        });

        $('#filter-status, #filter-method').on('change', () => table.ajax.reload());
        $('#btn-reset-filter').on('click', () => {
            $('#filter-status').val('');
            $('#filter-method').val('');
            table.ajax.reload();
        });
    }
});
</script>
@endpush
