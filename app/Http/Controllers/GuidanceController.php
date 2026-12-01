<?php

namespace App\Http\Controllers;

use App\Models\Counselor;
use App\Models\Guidance;
use App\Models\Rayon;
use App\Models\StoryFollowUp;
use App\Models\Student;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class GuidanceController extends Controller
{
    public function index(Request $request): View
    {
        $user = Auth::user();

        $query = Guidance::with(['student.user', 'student.rayon', 'teacher.user', 'counselor.user']);

        if (($user->isRayon() || $user->isTeacher()) && $user->teacher) {
            $query->where('teacher_id', $user->teacher->id);
        }

        if ($search = $request->string('search')->trim()->value()) {
            $query->where(function ($q) use ($search) {
                $q->where('summary', 'like', "%{$search}%")
                    ->orWhere('guidance_type', 'like', "%{$search}%")
                    ->orWhereHas('student.user', fn ($uq) => $uq->where('name', 'like', "%{$search}%"));
            });
        }

        if ($recordType = $request->string('record_type')->trim()->value()) {
            $query->where('record_type', $recordType);
        }

        if ($status = $request->string('status')->trim()->value()) {
            $query->where('status', $status);
        }

        $guidances = $query->orderByDesc('guidance_date')->paginate(10)->withQueryString();

        return view('guidances.index', compact('guidances'));
    }

    public function rayonStudents(Request $request): View
    {
        $user = Auth::user();
        $teacher = $user->teacher;
        $rayons = $teacher ? Rayon::where('counselor_teacher_id', $teacher->id)->get() : collect();
        $rayonIds = $rayons->pluck('id');

        $query = Student::with(['user', 'major', 'rayon'])
            ->whereIn('rayon_id', $rayonIds);

        if ($search = $request->string('search')->trim()->value()) {
            $query->where(function ($q) use ($search) {
                $q->where('nis', 'like', "%{$search}%")
                    ->orWhereHas('user', fn ($uq) => $uq->where('name', 'like', "%{$search}%"));
            });
        }

        $students = $query->orderBy('grade_level')->paginate(10)->withQueryString();

        return view('teacher.students', compact('students', 'rayons'));
    }

    public function create(): View
    {
        $students = Student::with(['user', 'rayon', 'major'])->get();
        $counselors = Counselor::with('user')->where('is_available', true)->get();

        return view('guidances.create', compact('students', 'counselors'));
    }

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

    public function followUpHistory(Request $request): View
    {
        $query = StoryFollowUp::with(['story.student.user', 'story.category', 'counselor.user']);

        if ($search = $request->string('search')->trim()->value()) {
            $query->where(function ($q) use ($search) {
                $q->where('action_taken', 'like', "%{$search}%")
                    ->orWhere('notes', 'like', "%{$search}%")
                    ->orWhereHas('story', fn ($sq) => $sq->where('title', 'like', "%{$search}%"));
            });
        }

        if ($status = $request->string('status')->trim()->value()) {
            $query->where('status', $status);
        }

        $followUps = $query->orderByDesc('follow_up_date')->paginate(10)->withQueryString();

        return view('follow-ups.index', compact('followUps'));
    }

    public function reportFollowUpPrint(Request $request): View
    {
        $followUps = StoryFollowUp::with(['story.student.user', 'story.category', 'counselor.user'])
            ->when($request->string('status')->trim()->value(), fn ($q, $s) => $q->where('status', $s))
            ->orderByDesc('follow_up_date')
            ->get();

        return view('reports.follow-ups-print', compact('followUps'));
    }
}
