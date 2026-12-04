<?php

namespace App\Http\Controllers;

use App\Models\CounselingSchedule;
use App\Models\Counselor;
use App\Models\Setting;
use App\Models\Story;
use App\Models\Student;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Yajra\DataTables\Facades\DataTables;

/**
 * Mengelola jadwal konseling (pengajuan, persetujuan/penolakan siswa, pembaruan status BK, kalender, deteksi bentrok, dan laporan).
 */
class CounselingController extends Controller
{
    /**
     * Menampilkan daftar jadwal konseling (Yajra DataTables JSON saat AJAX, atau view Blade beserta data kalender).
     */
    public function index(Request $request): View|JsonResponse
    {
        $user = Auth::user();
        $counselorProposedIds = $this->getCounselorProposedScheduleIds();

        $query = CounselingSchedule::with(['student.user', 'student.rayon', 'counselor.user', 'story']);

        if ($user->isStudent() && $user->student) {
            $query->where('student_id', $user->student->id);
        } elseif ($user->isCounselor() && $user->counselor) {
            $query->where('counselor_id', $user->counselor->id);
        }

        if ($status = $request->string('status')->trim()->value()) {
            $query->where('status', $status);
        }

        if ($method = $request->string('method')->trim()->value()) {
            $query->where('method', $method);
        }

        if ($request->ajax()) {
            return DataTables::of($query)
                ->addColumn('schedule_datetime', function (CounselingSchedule $s) {
                    $date = $s->scheduled_date?->translatedFormat('d M Y') ?? '-';
                    $start = $s->start_time ? Carbon::parse($s->start_time)->format('H.i') : '--:--';
                    $end = $s->end_time ? Carbon::parse($s->end_time)->format('H.i') : '--:--';
                    $hasConflict = $this->hasScheduleConflict($s);

                    $html = '<span class="font-semibold text-[#2A1E1B]">'.e($date).'</span>'
                        .'<span class="block text-[#6F635B] mt-0.5">'.e("{$start}–{$end} WIB").'</span>';

                    if ($hasConflict) {
                        $html .= '<span class="inline-flex items-center gap-1 mt-1 px-2 py-0.5 rounded-full bg-[#790D16]/15 text-[#790D16] text-[11px] font-semibold">'
                            .'⚠ Jam bentrok dengan jadwal konselor lain'
                            .'</span>';
                    }

                    return $html;
                })
                ->addColumn('student_name', fn (CounselingSchedule $s) => e($s->student?->user?->name ?? '-'))
                ->addColumn('counselor_name', fn (CounselingSchedule $s) => e($s->counselor?->user?->name ?? '-'))
                ->addColumn('method_location', function (CounselingSchedule $s) {
                    $methodLabel = $s->method === 'online' ? 'Daring' : 'Tatap muka';
                    $location = $s->location_or_link ?: 'Ruang BK';

                    return '<span class="font-medium text-[#2A1E1B]">'.e($methodLabel).'</span>'
                        .'<span class="block text-[#6F635B]">'.e($location).'</span>';
                })
                ->addColumn('status_badge', function (CounselingSchedule $s) {
                    $badgeColor = match ($s->status) {
                        'approved' => 'bg-[#AEC4D4]/60 text-[#2A1E1B]',
                        'completed' => 'bg-[#E5D3AF] text-[#2A1E1B]',
                        'cancelled' => 'bg-[#790D16]/15 text-[#790D16]',
                        default => 'bg-[#E5D3AF]/70 text-[#2A1E1B]',
                    };
                    $statusLabel = match ($s->status) {
                        'approved' => 'Dikonfirmasi',
                        'completed' => 'Selesai',
                        'cancelled' => 'Dibatalkan',
                        default => 'Menunggu',
                    };

                    return '<span class="px-2.5 py-1 rounded-full text-xs font-semibold '.$badgeColor.'">'.e($statusLabel).'</span>';
                })
                ->addColumn('action', function (CounselingSchedule $s) use ($user, $counselorProposedIds) {
                    if ($user->isCounselor()) {
                        if ($s->status === 'cancelled') {
                            return '<span class="text-xs font-medium text-[#790D16]">Konfirmasi dibatalkan</span>';
                        }

                        $options = '';
                        foreach (['pending' => 'Menunggu', 'approved' => 'Dikonfirmasi', 'completed' => 'Selesai', 'cancelled' => 'Dibatalkan'] as $st => $label) {
                            $selected = $s->status === $st ? 'selected' : '';
                            $options .= '<option value="'.$st.'" '.$selected.'>'.$label.'</option>';
                        }

                        return '<form method="POST" action="'.route('counseling.status', $s).'" class="inline-flex gap-1.5">'
                            .'<input type="hidden" name="_token" value="'.csrf_token().'">'
                            .'<input type="hidden" name="_method" value="PATCH">'
                            .'<select name="status" class="px-2 py-1 rounded-lg bg-white border border-[#E5D3AF] text-xs">'.$options.'</select>'
                            .'<button type="submit" class="px-2.5 py-1 rounded-lg bg-[#790D16] text-white text-xs font-semibold cursor-pointer">Simpan</button>'
                            .'</form>';
                    }

                    if ($user->isStudent()) {
                        if ($s->status === 'pending' && in_array($s->id, $counselorProposedIds, true)) {
                            return '<form method="POST" action="'.route('counseling.status', $s).'" class="inline-flex gap-1.5">'
                                .'<input type="hidden" name="_token" value="'.csrf_token().'">'
                                .'<input type="hidden" name="_method" value="PATCH">'
                                .'<select name="status" class="px-2 py-1 rounded-lg bg-white border border-[#E5D3AF] text-xs">'
                                .'<option value="approved">Setujui</option>'
                                .'<option value="cancelled">Tolak</option>'
                                .'</select>'
                                .'<button type="submit" class="px-2.5 py-1 rounded-lg bg-[#790D16] text-white text-xs font-semibold cursor-pointer">Simpan</button>'
                                .'</form>';
                        }

                        return '<span class="text-xs text-[#6F635B]">—</span>';
                    }

                    return '<span class="text-xs text-[#6F635B]">—</span>';
                })
                ->filterColumn('student_name', function ($q, $keyword) {
                    $q->whereHas('student.user', fn ($uq) => $uq->where('name', 'like', "%{$keyword}%"));
                })
                ->filterColumn('counselor_name', function ($q, $keyword) {
                    $q->whereHas('counselor.user', fn ($cq) => $cq->where('name', 'like', "%{$keyword}%"));
                })
                ->filterColumn('method_location', function ($q, $keyword) {
                    $q->where(function ($sub) use ($keyword) {
                        $sub->where('method', 'like', "%{$keyword}%")
                            ->orWhere('location_or_link', 'like', "%{$keyword}%");
                    });
                })
                ->orderColumn('schedule_datetime', 'scheduled_date $1, start_time $1')
                ->rawColumns(['schedule_datetime', 'method_location', 'status_badge', 'action'])
                ->make(true);
        }

        $counselors = Counselor::with('user')->where('is_available', true)->get();
        $students = Student::with('user')->get();
        $stories = Story::whereIn('status', ['pending', 'in_review'])->latest()->get();

        return view('counseling.index', compact('counselors', 'students', 'stories', 'counselorProposedIds'));
    }

    /**
     * Mengembalikan daftar tanggal terisi & slot jam jadwal konselor untuk kalender interaktif (JSON).
     */
    public function calendarSlots(Request $request): JsonResponse
    {
        $user = Auth::user();
        $month = $request->string('month')->trim()->value() ?: now()->format('Y-m');
        $selectedDate = $request->string('date')->trim()->value() ?: now()->format('Y-m-d');
        $counselorId = $user->isCounselor() && $user->counselor
            ? $user->counselor->id
            : $request->integer('counselor_id');

        try {
            $monthStart = Carbon::createFromFormat('Y-m', $month)->startOfMonth();
            $monthEnd = $monthStart->copy()->endOfMonth();
        } catch (\Throwable) {
            $monthStart = now()->startOfMonth();
            $monthEnd = now()->endOfMonth();
        }

        $monthQuery = CounselingSchedule::whereIn('status', ['pending', 'approved'])
            ->whereBetween('scheduled_date', [$monthStart->toDateString(), $monthEnd->toDateString()]);

        if ($counselorId) {
            $monthQuery->where('counselor_id', $counselorId);
        }

        $bookedDates = $monthQuery->pluck('scheduled_date')
            ->map(fn ($d) => Carbon::parse($d)->toDateString())
            ->unique()
            ->values()
            ->all();

        $dayQuery = CounselingSchedule::with(['student.user', 'counselor.user'])
            ->whereIn('status', ['pending', 'approved'])
            ->whereDate('scheduled_date', $selectedDate)
            ->orderBy('start_time');

        if ($counselorId) {
            $dayQuery->where('counselor_id', $counselorId);
        }

        $slots = $dayQuery->get()->map(function (CounselingSchedule $s) use ($user) {
            $isOwn = $user->isStudent() && $user->student?->id === $s->student_id;
            $studentLabel = $user->isStudent()
                ? ($isOwn ? 'Jadwal Saya' : 'Slot Terisi (Murid Lain)')
                : ($s->student?->user?->name ?? '-');

            return [
                'id' => $s->id,
                'counselor_id' => $s->counselor_id,
                'counselor_name' => $s->counselor?->user?->name ?? 'Guru BK',
                'student_label' => $studentLabel,
                'is_own' => $isOwn,
                'start_time' => $s->start_time ? Carbon::parse($s->start_time)->format('H:i') : '',
                'end_time' => $s->end_time ? Carbon::parse($s->end_time)->format('H:i') : '',
                'time_range' => ($s->start_time ? Carbon::parse($s->start_time)->format('H.i') : '--:--')
                    .'–'.($s->end_time ? Carbon::parse($s->end_time)->format('H.i') : '--:--').' WIB',
                'method' => $s->method === 'online' ? 'Daring' : 'Tatap muka',
                'status' => $s->status === 'approved' ? 'Dikonfirmasi' : 'Menunggu',
            ];
        })->values()->all();

        return response()->json([
            'month' => $monthStart->format('Y-m'),
            'selected_date' => $selectedDate,
            'booked_dates' => $bookedDates,
            'slots' => $slots,
        ]);
    }

    /**
     * Menyimpan pengajuan/jadwal konseling baru (status awal pending; mendeteksi jam bentrok milik konselor).
     */
    public function store(Request $request): RedirectResponse
    {
        $user = Auth::user();

        $validated = $request->validate([
            'story_id' => ['nullable', 'exists:stories,id'],
            'student_id' => [$user->isStudent() ? 'nullable' : 'required', 'exists:students,id'],
            'counselor_id' => [$user->isCounselor() ? 'nullable' : 'required', 'exists:counselors,id'],
            'scheduled_date' => ['required', 'date'],
            'start_time' => ['required'],
            'end_time' => ['required', 'after:start_time'],
            'method' => ['required', 'in:offline,online'],
            'location_or_link' => ['nullable', 'string', 'max:255'],
        ]);

        $studentId = $user->isStudent() ? $user->student?->id : $validated['student_id'];
        $counselorId = $user->isCounselor() ? $user->counselor?->id : $validated['counselor_id'];

        $schedule = CounselingSchedule::create([
            'story_id' => $validated['story_id'] ?? null,
            'student_id' => $studentId,
            'counselor_id' => $counselorId,
            'scheduled_date' => $validated['scheduled_date'],
            'start_time' => $validated['start_time'],
            'end_time' => $validated['end_time'],
            'method' => $validated['method'],
            'location_or_link' => $validated['location_or_link'] ?? null,
            'status' => 'pending',
            'created_at' => now(),
        ]);

        if ($user->isCounselor()) {
            $ids = $this->getCounselorProposedScheduleIds();
            $ids[] = $schedule->id;
            $this->saveCounselorProposedScheduleIds(array_values(array_unique($ids)));
        }

        $redirect = back()->with('status', 'Jadwal konseling berhasil dibuat.');

        if ($this->hasScheduleConflict($schedule)) {
            $redirect->with('conflict_warning', 'Perhatian: Jam yang dipilih bertabrakan dengan jadwal konseling lain milik konselor pada tanggal tersebut.');
        }

        return $redirect;
    }

    /**
     * Memperbarui status jadwal (siswa: setujui/tolak jadwal dari BK; konselor: ubah status sesi).
     */
    public function updateStatus(Request $request, CounselingSchedule $schedule): RedirectResponse
    {
        $user = Auth::user();

        if ($user->isStudent()) {
            $counselorProposedIds = $this->getCounselorProposedScheduleIds();

            if (
                $schedule->student_id !== $user->student?->id
                || $schedule->status !== 'pending'
                || ! in_array($schedule->id, $counselorProposedIds, true)
            ) {
                abort(403);
            }

            $validated = $request->validate([
                'status' => ['required', 'in:approved,cancelled'],
            ]);

            $schedule->update([
                'status' => $validated['status'],
            ]);

            $remaining = array_values(array_diff($counselorProposedIds, [$schedule->id]));
            $this->saveCounselorProposedScheduleIds($remaining);

            return back()->with('status', $validated['status'] === 'approved'
                ? 'Jadwal konseling berhasil disetujui.'
                : 'Jadwal konseling ditolak.');
        }

        $validated = $request->validate([
            'status' => ['required', 'in:pending,approved,completed,cancelled'],
            'location_or_link' => ['nullable', 'string', 'max:255'],
        ]);

        $schedule->update([
            'status' => $validated['status'],
            'location_or_link' => $validated['location_or_link'] ?? $schedule->location_or_link,
        ]);

        return back()->with('status', 'Status jadwal konseling berhasil diperbarui.');
    }

    /**
     * Mengekspor data jadwal dan realisasi konseling ke file CSV.
     */
    public function reportCsv(Request $request): StreamedResponse
    {
        $schedules = $this->filteredSchedules($request);
        $filename = 'laporan-jadwal-konseling-'.now()->format('Ymd-His').'.csv';

        return response()->streamDownload(function () use ($schedules) {
            $handle = fopen('php://output', 'w');
            fwrite($handle, "\xEF\xBB\xBF");
            fputcsv($handle, ['ID', 'Tanggal', 'Waktu', 'Siswa', 'Konselor', 'Metode', 'Lokasi/Link', 'Status'], ';');

            foreach ($schedules as $s) {
                fputcsv($handle, [
                    $s->id,
                    $s->scheduled_date?->format('Y-m-d'),
                    "{$s->start_time} - {$s->end_time}",
                    $s->student?->user?->name ?? '-',
                    $s->counselor?->user?->name ?? '-',
                    $s->method,
                    $s->location_or_link ?? '-',
                    $s->status,
                ], ';');
            }

            fclose($handle);
        }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    /**
     * Menampilkan halaman siap cetak (Print/PDF) laporan jadwal konseling.
     */
    public function reportPrint(Request $request): View
    {
        $schedules = $this->filteredSchedules($request);

        return view('reports.counseling-print', compact('schedules'));
    }

    /**
     * Memeriksa apakah jadwal aktif (pending/approved) bertabrakan dengan jadwal lain milik konselor di tanggal yang sama.
     */
    private function hasScheduleConflict(CounselingSchedule $schedule): bool
    {
        if (! in_array($schedule->status, ['pending', 'approved'], true) || ! $schedule->counselor_id || ! $schedule->scheduled_date) {
            return false;
        }

        return CounselingSchedule::where('id', '!=', $schedule->id)
            ->where('counselor_id', $schedule->counselor_id)
            ->whereDate('scheduled_date', $schedule->scheduled_date->toDateString())
            ->whereIn('status', ['pending', 'approved'])
            ->where('start_time', '<', $schedule->end_time)
            ->where('end_time', '>', $schedule->start_time)
            ->exists();
    }

    private function filteredSchedules(Request $request)
    {
        return CounselingSchedule::with(['student.user', 'counselor.user', 'story'])
            ->when($request->string('status')->trim()->value(), fn ($q, $s) => $q->where('status', $s))
            ->when($request->string('method')->trim()->value(), fn ($q, $m) => $q->where('method', $m))
            ->orderByDesc('scheduled_date')
            ->get();
    }

    /**
     * @return list<int>
     */
    private function getCounselorProposedScheduleIds(): array
    {
        $raw = Setting::where('setting_key', 'counselor_proposed_schedule_ids')->value('setting_value');
        $decoded = $raw ? json_decode($raw, true) : [];

        return is_array($decoded) ? array_map('intval', $decoded) : [];
    }

    /**
     * @param  list<int>  $ids
     */
    private function saveCounselorProposedScheduleIds(array $ids): void
    {
        Setting::updateOrCreate(
            ['setting_key' => 'counselor_proposed_schedule_ids'],
            [
                'setting_value' => json_encode($ids),
                'description' => 'ID jadwal konseling yang diajukan oleh Guru BK dan menunggu konfirmasi siswa.',
                'updated_by' => Auth::id(),
            ]
        );
    }
}
