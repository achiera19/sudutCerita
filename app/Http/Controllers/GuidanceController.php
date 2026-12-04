<?php

namespace App\Http\Controllers;

use App\Models\Counselor;
use App\Models\Guidance;
use App\Models\Rayon;
use App\Models\StoryFollowUp;
use App\Models\Student;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use Yajra\DataTables\Facades\DataTables;

/**
 * Mengelola bimbingan rayon, laporan murid dari guru ke BK, daftar siswa rayon, dan riwayat tindak lanjut.
 */
class GuidanceController extends Controller
{
    /**
     * Menampilkan daftar bimbingan rayon & laporan murid (Yajra DataTables JSON saat AJAX, atau view Blade).
     */
    public function index(Request $request): View|JsonResponse
    {
        $user = Auth::user();

        $query = Guidance::with(['student.user', 'student.rayon', 'teacher.user', 'counselor.user']);

        if (($user->isRayon() || $user->isTeacher()) && $user->teacher) {
            $query->where('teacher_id', $user->teacher->id);
        }

        if ($recordType = $request->string('record_type')->trim()->value()) {
            $query->where('record_type', $recordType);
        }

        if ($status = $request->string('status')->trim()->value()) {
            $query->where('status', $status);
        }

        if ($request->ajax()) {
            return DataTables::of($query)
                ->addColumn('student_info', function (Guidance $g) {
                    $name = e($g->student?->user?->name ?? '-');
                    $rayon = e($g->student?->rayon?->name ?? '');

                    return '<span class="font-semibold text-[#2A1E1B]">'.$name.'</span>'
                        .'<span class="block text-[#6F635B] text-xs font-normal">'.$rayon.'</span>';
                })
                ->addColumn('teacher_name', fn (Guidance $g) => e($g->teacher?->user?->name ?? '-'))
                ->addColumn('record_type_label', fn (Guidance $g) => e($g->record_type))
                ->addColumn('summary_text', fn (Guidance $g) => '<span class="text-xs text-[#2A1E1B]">'.e($g->summary).'</span>')
                ->addColumn('status_badge', fn (Guidance $g) => '<span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-[#AEC4D4]/50">'.e(strtoupper(str_replace('_', ' ', $g->status))).'</span>')
                ->addColumn('action', function (Guidance $g) use ($user) {
                    if (! $user->isCounselor()) {
                        return '';
                    }
                    $opts = '';
                    foreach (['pending', 'in_review', 'in_progress', 'completed', 'closed'] as $st) {
                        $sel = $g->status === $st ? 'selected' : '';
                        $opts .= '<option value="'.$st.'" '.$sel.'>'.ucfirst($st).'</option>';
                    }

                    return '<form method="POST" action="'.route('guidances.update', $g).'" class="inline-flex gap-1.5">'
                        .'<input type="hidden" name="_token" value="'.csrf_token().'">'
                        .'<input type="hidden" name="_method" value="PATCH">'
                        .'<select name="status" class="px-2 py-1 rounded-lg bg-white border border-[#E5D3AF] text-xs">'.$opts.'</select>'
                        .'<button type="submit" class="px-2.5 py-1 rounded-lg bg-[#790D16] text-white text-xs font-semibold cursor-pointer">Simpan</button>'
                        .'</form>';
                })
                ->filterColumn('student_info', fn ($q, $kw) => $q->whereHas('student.user', fn ($uq) => $uq->where('name', 'like', "%{$kw}%")))
                ->filterColumn('teacher_name', fn ($q, $kw) => $q->whereHas('teacher.user', fn ($uq) => $uq->where('name', 'like', "%{$kw}%")))
                ->filterColumn('summary_text', fn ($q, $kw) => $q->where('summary', 'like', "%{$kw}%")->orWhere('guidance_type', 'like', "%{$kw}%"))
                ->rawColumns(['student_info', 'summary_text', 'status_badge', 'action'])
                ->make(true);
        }

        $guidances = $query->orderByDesc('guidance_date')->paginate(10)->withQueryString();

        return view('guidances.index', compact('guidances'));
    }

    /**
     * Menampilkan daftar siswa yang berada di bawah rayon binaan Guru Rayon yang login (Yajra DataTables).
     */
    public function rayonStudents(Request $request): View|JsonResponse
    {
        $user = Auth::user();
        $teacher = $user->teacher;
        $rayons = $teacher ? Rayon::where('counselor_teacher_id', $teacher->id)->get() : collect();
        $rayonIds = $rayons->pluck('id');

        $query = Student::with(['user', 'major', 'rayon'])
            ->whereIn('rayon_id', $rayonIds);

        if ($request->ajax()) {
            return DataTables::of($query)
                ->addColumn('student_name', function (Student $st) {
                    return '<span class="font-semibold text-[#2A1E1B]">'.e($st->user?->name ?? '-').'</span>'
                        .'<span class="block text-[#6F635B] text-xs font-normal">'.e($st->nis).'</span>';
                })
                ->addColumn('grade', fn (Student $st) => 'Kelas '.e($st->grade_level))
                ->addColumn('major_code', fn (Student $st) => e($st->major?->code ?? '-'))
                ->addColumn('rayon_name', fn (Student $st) => e($st->rayon?->name ?? '-'))
                ->addColumn('action', fn (Student $st) => '<a href="'.route('guidances.create', ['student_id' => $st->id]).'" class="text-xs font-semibold text-[#790D16] hover:underline">Catat / Lapor →</a>')
                ->filterColumn('student_name', fn ($q, $kw) => $q->where('nis', 'like', "%{$kw}%")->orWhereHas('user', fn ($uq) => $uq->where('name', 'like', "%{$kw}%")))
                ->rawColumns(['student_name', 'action'])
                ->make(true);
        }

        $students = $query->orderBy('grade_level')->paginate(10)->withQueryString();

        return view('teacher.students', compact('students', 'rayons'));
    }

    /**
     * Menampilkan form untuk mencatat bimbingan rayon atau melaporkan kondisi murid ke Guru BK.
     */
    public function create(): View
    {
        $students = Student::with(['user', 'rayon', 'major'])->get();
        $counselors = Counselor::with('user')->where('is_available', true)->get();

        return view('guidances.create', compact('students', 'counselors'));
    }

    /**
     * Menyimpan catatan bimbingan rayon atau laporan murid baru ke tabel guidances.
     */
    public function store(Request $request): RedirectResponse
    {
        $user = Auth::user();
        $teacher = $user->teacher;

        if (! $teacher) {
            return back()->withErrors(['teacher' => 'Profil guru tidak ditemukan.']);
        }

        $validated = $request->validate([
            'student_id' => ['required', 'exists:students,id'],
            'record_type' => ['required', 'in:student_report,rayon_guidance'],
            'guidance_type' => ['nullable', 'string', 'max:100'],
            'summary' => ['required', 'string'],
            'counselor_id' => ['nullable', 'exists:counselors,id'],
            'guidance_date' => ['nullable', 'date'],
        ]);

        Guidance::create([
            'student_id' => $validated['student_id'],
            'teacher_id' => $teacher->id,
            'record_type' => $validated['record_type'],
            'guidance_type' => $validated['guidance_type'] ?? null,
            'summary' => $validated['summary'],
            'counselor_id' => $validated['counselor_id'] ?? null,
            'status' => 'pending',
            'guidance_date' => $validated['guidance_date'] ?? now(),
            'created_at' => now(),
        ]);

        return redirect()->route('guidances.index')->with('status', 'Catatan bimbingan / laporan murid berhasil disimpan.');
    }

    /**
     * Memperbarui status dan catatan tindak lanjut oleh Konselor BK.
     */
    public function update(Request $request, Guidance $guidance): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'in:pending,in_review,in_progress,completed,closed'],
            'counselor_notes' => ['nullable', 'string'],
        ]);

        $counselorId = Auth::user()->counselor?->id ?? $guidance->counselor_id;

        $guidance->update([
            'status' => $validated['status'],
            'counselor_notes' => $validated['counselor_notes'] ?? $guidance->counselor_notes,
            'counselor_id' => $counselorId,
        ]);

        return back()->with('status', 'Catatan bimbingan berhasil diperbarui.');
    }

    /**
     * Menampilkan riwayat seluruh tindak lanjut kasus aduan siswa (Yajra DataTables).
     */
    public function followUpHistory(Request $request): View|JsonResponse
    {
        $user = Auth::user();
        $query = StoryFollowUp::with(['story.student.user', 'story.category', 'counselor.user']);

        if ($status = $request->string('status')->trim()->value()) {
            $query->where('status', $status);
        }

        if ($request->ajax()) {
            return DataTables::of($query)
                ->addColumn('story_title', fn (StoryFollowUp $fu) => '<a href="'.route('stories.show', $fu->story_id).'" class="font-semibold text-[#2A1E1B] hover:text-[#790D16] hover:underline">'.e($fu->story?->title ?? '-').'</a>')
                ->addColumn('counselor_name', fn (StoryFollowUp $fu) => e($fu->counselor?->user?->name ?? '-'))
                ->addColumn('action_taken_text', fn (StoryFollowUp $fu) => e($fu->action_taken))
                ->addColumn('follow_up_date_fmt', fn (StoryFollowUp $fu) => e($fu->follow_up_date?->format('d M Y H:i') ?? '-'))
                ->addColumn('status_badge', fn (StoryFollowUp $fu) => '<span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-[#AEC4D4]/50">'.e(strtoupper($fu->status)).'</span>')
                ->addColumn('action', function (StoryFollowUp $fu) use ($user) {
                    if (! $user->isCounselor() || $fu->status !== 'scheduled') {
                        return '<span class="text-xs text-[#6F635B]">—</span>';
                    }

                    return '<form method="POST" action="'.route('follow-ups.complete', $fu).'">'
                        .'<input type="hidden" name="_token" value="'.csrf_token().'">'
                        .'<input type="hidden" name="_method" value="PATCH">'
                        .'<button type="submit" class="px-3 py-1 rounded-lg bg-[#790D16] text-white text-xs font-semibold cursor-pointer">Selesaikan</button>'
                        .'</form>';
                })
                ->filterColumn('story_title', fn ($q, $kw) => $q->whereHas('story', fn ($sq) => $sq->where('title', 'like', "%{$kw}%")))
                ->filterColumn('action_taken_text', fn ($q, $kw) => $q->where('action_taken', 'like', "%{$kw}%")->orWhere('notes', 'like', "%{$kw}%"))
                ->rawColumns(['story_title', 'status_badge', 'action'])
                ->make(true);
        }

        $followUps = $query->orderByDesc('follow_up_date')->paginate(10)->withQueryString();

        return view('follow-ups.index', compact('followUps'));
    }

    /**
     * Menampilkan halaman siap cetak (Print/PDF) laporan tindak lanjut kasus.
     */
    public function reportFollowUpPrint(Request $request): View
    {
        $followUps = StoryFollowUp::with(['story.student.user', 'story.category', 'counselor.user'])
            ->when($request->string('status')->trim()->value(), fn ($q, $s) => $q->where('status', $s))
            ->orderByDesc('follow_up_date')
            ->get();

        return view('reports.follow-ups-print', compact('followUps'));
    }
}
