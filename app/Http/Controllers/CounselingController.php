<?php

namespace App\Http\Controllers;

use App\Models\CounselingSchedule;
use App\Models\Counselor;
use App\Models\Story;
use App\Models\Student;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class CounselingController extends Controller
{
    public function index(Request $request): View
    {
        $user = Auth::user();

        $query = CounselingSchedule::with(['student.user', 'student.rayon', 'counselor.user', 'story']);

        if ($user->isStudent() && $user->student) {
            $query->where('student_id', $user->student->id);
        } elseif ($user->isCounselor() && $user->counselor) {
            $query->where('counselor_id', $user->counselor->id);
        }

        if ($search = $request->string('search')->trim()->value()) {
            $query->where(function ($q) use ($search) {
                $q->whereHas('student.user', fn ($uq) => $uq->where('name', 'like', "%{$search}%"))
                    ->orWhereHas('counselor.user', fn ($cq) => $cq->where('name', 'like', "%{$search}%"))
                    ->orWhere('location_or_link', 'like', "%{$search}%");
            });
        }

        if ($status = $request->string('status')->trim()->value()) {
            $query->where('status', $status);
        }

        if ($method = $request->string('method')->trim()->value()) {
            $query->where('method', $method);
        }

        $schedules = $query->orderByDesc('scheduled_date')->orderBy('start_time')->paginate(10)->withQueryString();
        $counselors = Counselor::with('user')->where('is_available', true)->get();
        $students = Student::with('user')->get();
        $stories = Story::whereIn('status', ['pending', 'in_review'])->latest()->get();

        return view('counseling.index', compact('schedules', 'counselors', 'students', 'stories'));
    }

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

        CounselingSchedule::create([
            'story_id' => $validated['story_id'] ?? null,
            'student_id' => $studentId,
            'counselor_id' => $counselorId,
            'scheduled_date' => $validated['scheduled_date'],
            'start_time' => $validated['start_time'],
            'end_time' => $validated['end_time'],
            'method' => $validated['method'],
            'location_or_link' => $validated['location_or_link'] ?? null,
            'status' => $user->isCounselor() ? 'approved' : 'pending',
            'created_at' => now(),
        ]);

        return back()->with('status', 'Jadwal konseling berhasil dibuat.');
    }

    public function updateStatus(Request $request, CounselingSchedule $schedule): RedirectResponse
    {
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

    public function reportCsv(Request $request): StreamedResponse
    {
        $schedules = $this->filteredSchedules($request);
        $filename = 'laporan-jadwal-konseling-'.now()->format('Ymd-His').'.csv';

        return response()->streamDownload(function () use ($schedules) {
            $handle = fopen('php://output', 'w');
            fwrite($handle, "\xEF\xBB\xBF");
            fputcsv($handle, ['ID', 'Tanggal', 'Waktu', 'Siswa', 'Konselor', 'Metode', 'Lokasi/Link', 'Status']);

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
                ]);
            }

            fclose($handle);
        }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    public function reportPrint(Request $request): View
    {
        $schedules = $this->filteredSchedules($request);

        return view('reports.counseling-print', compact('schedules'));
    }

    private function filteredSchedules(Request $request)
    {
        return CounselingSchedule::with(['student.user', 'counselor.user', 'story'])
            ->when($request->string('status')->trim()->value(), fn ($q, $s) => $q->where('status', $s))
            ->when($request->string('method')->trim()->value(), fn ($q, $m) => $q->where('method', $m))
            ->orderByDesc('scheduled_date')
            ->get();
    }
}
