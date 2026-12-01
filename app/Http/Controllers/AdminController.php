<?php

namespace App\Http\Controllers;

use App\Models\CounselingSchedule;
use App\Models\Counselor;
use App\Models\Guidance;
use App\Models\Major;
use App\Models\Rayon;
use App\Models\RegistrationToken;
use App\Models\Setting;
use App\Models\Story;
use App\Models\StoryCategory;
use App\Models\StoryFollowUp;
use App\Models\Student;
use App\Models\Teacher;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\View\View;

class AdminController extends Controller
{
    public function recap(Request $request): View
    {
        $tab = $request->string('tab')->trim()->value() ?: 'stories';
        $search = $request->string('search')->trim()->value();
        $status = $request->string('status')->trim()->value();

        $stories = Story::with(['student.user', 'student.rayon', 'counselor.user', 'category'])
            ->when($tab === 'stories' && $search, fn ($q) => $q->where('title', 'like', "%{$search}%")
                ->orWhereHas('student.user', fn ($uq) => $uq->where('name', 'like', "%{$search}%")))
            ->when($tab === 'stories' && $status, fn ($q) => $q->where('status', $status))
            ->latest()
            ->paginate(10, ['*'], 'stories_page')
            ->withQueryString();

        $followUps = StoryFollowUp::with(['story.student.user', 'counselor.user'])
            ->when($tab === 'follow_ups' && $search, fn ($q) => $q->where('action_taken', 'like', "%{$search}%")
                ->orWhereHas('story', fn ($sq) => $sq->where('title', 'like', "%{$search}%")))
            ->when($tab === 'follow_ups' && $status, fn ($q) => $q->where('status', $status))
            ->orderByDesc('follow_up_date')
            ->paginate(10, ['*'], 'followups_page')
            ->withQueryString();

        $schedules = CounselingSchedule::with(['student.user', 'counselor.user'])
            ->when($tab === 'counseling' && $search, fn ($q) => $q->where('location_or_link', 'like', "%{$search}%")
                ->orWhereHas('student.user', fn ($uq) => $uq->where('name', 'like', "%{$search}%")))
            ->when($tab === 'counseling' && $status, fn ($q) => $q->where('status', $status))
            ->orderByDesc('scheduled_date')
            ->paginate(10, ['*'], 'schedules_page')
            ->withQueryString();

        $guidances = Guidance::with(['student.user', 'student.rayon', 'teacher.user', 'counselor.user'])
            ->when($tab === 'guidances' && $search, fn ($q) => $q->where('summary', 'like', "%{$search}%")
                ->orWhereHas('student.user', fn ($uq) => $uq->where('name', 'like', "%{$search}%")))
            ->when($tab === 'guidances' && $status, fn ($q) => $q->where('status', $status))
            ->orderByDesc('guidance_date')
            ->paginate(10, ['*'], 'guidances_page')
            ->withQueryString();

        return view('admin.recap', compact('tab', 'search', 'status', 'stories', 'followUps', 'schedules', 'guidances'));
    }

    public function dashboard(): View
    {
        $stats = [
            'active_users' => User::where('status', 'active')->count(),
            'students_count' => Student::count(),
            'teachers_count' => Teacher::count() + Counselor::count(),
            'pending_approvals' => User::where('status', 'pending')->count(),
            'total_stories' => Story::count(),
            'pending_stories' => Story::where('status', 'pending')->count(),
            'in_review_stories' => Story::where('status', 'in_review')->count(),
            'resolved_stories' => Story::whereIn('status', ['resolved', 'closed'])->count(),
        ];

        $pendingUsers = User::with(['teacher', 'counselor', 'registrationToken'])
            ->where('status', 'pending')
            ->latest()
            ->take(5)
            ->get();

        $recentStories = Story::with(['student.user', 'category', 'counselor.user'])
            ->latest()
            ->take(5)
            ->get();

        return view('dashboard.admin', compact('stats', 'pendingUsers', 'recentStories'));
    }

    public function studentDashboard(): View
    {
        $user = Auth::user();
        $student = $user->student;

        $stories = $student
            ? Story::with(['category', 'counselor.user', 'responses.sender'])
                ->where('student_id', $student->id)
                ->latest()
                ->take(5)
                ->get()
            : collect();

        $upcomingSchedule = $student
            ? CounselingSchedule::with(['counselor.user'])
                ->where('student_id', $student->id)
                ->whereIn('status', ['pending', 'approved'])
                ->orderBy('scheduled_date')
                ->first()
            : null;

        $stats = [
            'active_stories' => $student ? Story::where('student_id', $student->id)->whereIn('status', ['pending', 'in_review'])->count() : 0,
            'resolved_stories' => $student ? Story::where('student_id', $student->id)->whereIn('status', ['resolved', 'closed'])->count() : 0,
            'upcoming_schedules' => $student ? CounselingSchedule::where('student_id', $student->id)->whereIn('status', ['pending', 'approved'])->count() : 0,
        ];

        return view('dashboard.student', compact('student', 'stories', 'upcomingSchedule', 'stats'));
    }

    public function counselorDashboard(): View
    {
        $user = Auth::user();
        $counselor = $user->counselor;

        $stories = Story::with(['student.user', 'student.rayon', 'category'])
            ->latest()
            ->take(6)
            ->get();

        $upcomingSchedules = CounselingSchedule::with(['student.user', 'counselor.user'])
            ->when($counselor, fn ($q) => $q->where('counselor_id', $counselor->id))
            ->whereIn('status', ['pending', 'approved'])
            ->orderBy('scheduled_date')
            ->take(5)
            ->get();

        $stats = [
            'pending_stories' => Story::where('status', 'pending')->count(),
            'in_review_stories' => Story::where('status', 'in_review')->count(),
            'resolved_stories' => Story::whereIn('status', ['resolved', 'closed'])->count(),
            'upcoming_schedules' => CounselingSchedule::whereIn('status', ['pending', 'approved'])->count(),
        ];

        return view('dashboard.counselor', compact('counselor', 'stories', 'upcomingSchedules', 'stats'));
    }

    public function teacherDashboard(): View
    {
        $user = Auth::user();
        $teacher = $user->teacher;

        $guidances = Guidance::with(['student.user', 'counselor.user'])
            ->when($teacher, fn ($q) => $q->where('teacher_id', $teacher->id))
            ->latest('guidance_date')
            ->take(6)
            ->get();

        $rayons = $teacher ? Rayon::where('counselor_teacher_id', $teacher->id)->withCount('students')->get() : collect();

        $stats = [
            'total_guidances' => $teacher ? Guidance::where('teacher_id', $teacher->id)->count() : 0,
            'pending_guidances' => $teacher ? Guidance::where('teacher_id', $teacher->id)->where('status', 'pending')->count() : 0,
            'rayon_students' => $rayons->sum('students_count'),
        ];

        return view('dashboard.teacher', compact('teacher', 'guidances', 'rayons', 'stats'));
    }

    public function approvals(Request $request): View
    {
        $pendingUsers = User::with(['teacher', 'counselor', 'registrationToken'])
            ->where('status', 'pending')
            ->when($request->string('role')->trim()->value(), fn ($q, $r) => $q->where('role', $r))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.approvals', compact('pendingUsers'));
    }

    public function approveUser(User $user): RedirectResponse
    {
        $user->update([
            'status' => 'active',
            'approved_by' => Auth::id(),
            'rejection_reason' => null,
        ]);

        return back()->with('status', "Akun {$user->name} berhasil disetujui.");
    }

    public function rejectUser(Request $request, User $user): RedirectResponse
    {
        $validated = $request->validate([
            'rejection_reason' => ['nullable', 'string', 'max:500'],
        ]);

        $user->update([
            'status' => 'rejected',
            'approved_by' => Auth::id(),
            'rejection_reason' => $validated['rejection_reason'] ?? 'Tidak memenuhi verifikasi.',
        ]);

        return back()->with('status', "Akun {$user->name} ditolak.");
    }

    public function students(Request $request): View
    {
        $query = Student::with(['user', 'major', 'rayon']);

        if ($search = $request->string('search')->trim()->value()) {
            $query->where(function ($q) use ($search) {
                $q->where('nis', 'like', "%{$search}%")
                    ->orWhereHas('user', fn ($uq) => $uq->where('name', 'like', "%{$search}%")->orWhere('email', 'like', "%{$search}%"));
            });
        }

        if ($grade = $request->string('grade_level')->trim()->value()) {
            $query->where('grade_level', $grade);
        }

        if ($majorId = $request->integer('major_id')) {
            $query->where('major_id', $majorId);
        }

        if ($rayonId = $request->integer('rayon_id')) {
            $query->where('rayon_id', $rayonId);
        }

        $students = $query->paginate(10)->withQueryString();
        $majors = Major::orderBy('name')->get();
        $rayons = Rayon::orderBy('name')->get();

        return view('admin.students', compact('students', 'majors', 'rayons'));
    }

    public function teachers(Request $request): View
    {
        $query = Teacher::with(['user', 'rayons']);

        if ($search = $request->string('search')->trim()->value()) {
            $query->where(function ($q) use ($search) {
                $q->where('nip', 'like', "%{$search}%")
                    ->orWhere('subject', 'like', "%{$search}%")
                    ->orWhereHas('user', fn ($uq) => $uq->where('name', 'like', "%{$search}%"));
            });
        }

        if ($status = $request->string('status')->trim()->value()) {
            $query->whereHas('user', fn ($uq) => $uq->where('status', $status));
        }

        $teachers = $query->paginate(10)->withQueryString();

        return view('admin.teachers', compact('teachers'));
    }

    public function counselors(Request $request): View
    {
        $query = Counselor::with(['user'])->withCount('stories');

        if ($search = $request->string('search')->trim()->value()) {
            $query->where(function ($q) use ($search) {
                $q->where('nip', 'like', "%{$search}%")
                    ->orWhere('specialization', 'like', "%{$search}%")
                    ->orWhereHas('user', fn ($uq) => $uq->where('name', 'like', "%{$search}%"));
            });
        }

        if ($request->filled('is_available')) {
            $query->where('is_available', $request->boolean('is_available'));
        }

        $counselors = $query->paginate(10)->withQueryString();

        return view('admin.counselors', compact('counselors'));
    }

    public function toggleCounselorAvailability(Counselor $counselor): RedirectResponse
    {
        $counselor->update(['is_available' => ! $counselor->is_available]);

        return back()->with('status', 'Status ketersediaan konselor diperbarui.');
    }

    public function masterData(): View
    {
        $rayons = Rayon::with('counselorTeacher.user')->withCount('students')->orderBy('name')->get();
        $majors = Major::withCount('students')->orderBy('name')->get();
        $categories = StoryCategory::withCount('stories')->orderBy('name')->get();
        $tokens = RegistrationToken::with('creator')->latest()->get();
        $teachers = Teacher::with('user')->get();
        $settings = Setting::all();

        return view('admin.master', compact('rayons', 'majors', 'categories', 'tokens', 'teachers', 'settings'));
    }

    public function storeRayon(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100', 'unique:rayons,name'],
            'counselor_teacher_id' => ['nullable', 'exists:teachers,id'],
        ]);

        Rayon::create($validated);

        return back()->with('status', 'Data rayon berhasil ditambahkan.');
    }

    public function deleteRayon(Rayon $rayon): RedirectResponse
    {
        $rayon->delete();

        return back()->with('status', 'Data rayon berhasil dihapus.');
    }

    public function storeMajor(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'code' => ['required', 'string', 'max:20', 'unique:majors,code'],
            'name' => ['required', 'string', 'max:100'],
        ]);

        Major::create($validated);

        return back()->with('status', 'Jurusan berhasil ditambahkan.');
    }

    public function storeToken(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'role' => ['required', 'in:rayon,counselor,teacher'],
            'description' => ['nullable', 'string', 'max:255'],
            'expires_at' => ['nullable', 'date'],
        ]);

        $plainToken = strtoupper($validated['role']).'-'.Str::upper(Str::random(10));

        RegistrationToken::create([
            'role' => $validated['role'],
            'token_hash' => Hash::make($plainToken),
            'token_hint' => substr($plainToken, 0, 6).'****',
            'description' => $validated['description'] ?? null,
            'is_active' => true,
            'expires_at' => $validated['expires_at'] ?? null,
            'created_by' => Auth::id(),
        ]);

        return back()->with('status', "Token baru dibuat (salin sekarang, tidak akan ditampilkan lagi): {$plainToken}");
    }

    public function toggleToken(RegistrationToken $token): RedirectResponse
    {
        $token->update(['is_active' => ! $token->is_active]);

        return back()->with('status', 'Status token registrasi diperbarui.');
    }
}
