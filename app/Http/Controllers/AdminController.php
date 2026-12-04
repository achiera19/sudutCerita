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
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Yajra\DataTables\Facades\DataTables;

/**
 * Mengelola dashboard tiap peran, rekapitulasi layanan (read-only), persetujuan guru, serta master data & token.
 */
class AdminController extends Controller
{
    /**
     * Menampilkan halaman Rekapitulasi Layanan terpadu (read-only) untuk Admin dengan 4 tab monitoring (Yajra DataTables).
     */
    public function recap(Request $request): View|JsonResponse
    {
        $tab = $request->string('tab')->trim()->value() ?: 'stories';
        $status = $request->string('status')->trim()->value();

        if ($request->ajax()) {
            if ($tab === 'stories') {
                $q = Story::with(['student.user', 'counselor.user', 'category'])
                    ->when($status, fn ($sq) => $sq->where('status', $status));

                return DataTables::of($q)
                    ->addColumn('student_name', fn (Story $s) => $s->is_anonymous ? '<span class="italic text-[#6F635B]">Anonim</span>' : e($s->student?->user?->name ?? '-'))
                    ->addColumn('category_name', fn (Story $s) => e($s->category?->name ?? 'Umum'))
                    ->addColumn('counselor_name', fn (Story $s) => e($s->counselor?->user?->name ?? 'Belum ditugaskan'))
                    ->addColumn('status_badge', fn (Story $s) => '<span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-[#AEC4D4]/50">'.e(strtoupper(str_replace('_', ' ', $s->status))).'</span>')
                    ->addColumn('detail_link', fn (Story $s) => '<a href="'.route('stories.show', $s).'" class="text-xs font-semibold text-[#790D16] hover:underline">Lihat →</a>')
                    ->filterColumn('student_name', fn ($sq, $kw) => $sq->where('is_anonymous', false)->whereHas('student.user', fn ($uq) => $uq->where('name', 'like', "%{$kw}%")))
                    ->rawColumns(['student_name', 'status_badge', 'detail_link'])
                    ->make(true);
            }

            if ($tab === 'follow_ups') {
                $q = StoryFollowUp::with(['story.student.user', 'counselor.user'])
                    ->when($status, fn ($fq) => $fq->where('status', $status));

                return DataTables::of($q)
                    ->addColumn('story_title', fn (StoryFollowUp $fu) => e($fu->story?->title ?? '-'))
                    ->addColumn('counselor_name', fn (StoryFollowUp $fu) => e($fu->counselor?->user?->name ?? '-'))
                    ->addColumn('follow_up_date_fmt', fn (StoryFollowUp $fu) => e($fu->follow_up_date?->format('d M Y H:i') ?? '-'))
                    ->addColumn('status_badge', fn (StoryFollowUp $fu) => '<span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-[#AEC4D4]/50">'.e(strtoupper($fu->status)).'</span>')
                    ->filterColumn('story_title', fn ($fq, $kw) => $fq->whereHas('story', fn ($sq) => $sq->where('title', 'like', "%{$kw}%")))
                    ->rawColumns(['status_badge'])
                    ->make(true);
            }

            if ($tab === 'counseling') {
                $q = CounselingSchedule::with(['student.user', 'counselor.user'])
                    ->when($status, fn ($cq) => $cq->where('status', $status));

                return DataTables::of($q)
                    ->addColumn('schedule_datetime', function (CounselingSchedule $s) {
                        $d = $s->scheduled_date?->translatedFormat('d M Y') ?? '-';
                        $st = $s->start_time ? Carbon::parse($s->start_time)->format('H.i') : '--:--';
                        $en = $s->end_time ? Carbon::parse($s->end_time)->format('H.i') : '--:--';

                        return '<span class="font-semibold text-[#2A1E1B]">'.e($d).'</span><span class="block text-[#6F635B] text-xs">'.e("{$st}–{$en} WIB").'</span>';
                    })
                    ->addColumn('student_name', fn (CounselingSchedule $s) => e($s->student?->user?->name ?? '-'))
                    ->addColumn('counselor_name', fn (CounselingSchedule $s) => e($s->counselor?->user?->name ?? '-'))
                    ->addColumn('method_location', fn (CounselingSchedule $s) => e(($s->method === 'online' ? 'Daring' : 'Tatap muka').' · '.($s->location_or_link ?: 'Ruang BK')))
                    ->addColumn('status_badge', fn (CounselingSchedule $s) => '<span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-[#AEC4D4]/50">'.e(strtoupper($s->status)).'</span>')
                    ->filterColumn('student_name', fn ($cq, $kw) => $cq->whereHas('student.user', fn ($uq) => $uq->where('name', 'like', "%{$kw}%")))
                    ->rawColumns(['schedule_datetime', 'status_badge'])
                    ->make(true);
            }

            $q = Guidance::with(['student.user', 'student.rayon', 'teacher.user'])
                ->when($status, fn ($gq) => $gq->where('status', $status));

            return DataTables::of($q)
                ->addColumn('student_info', fn (Guidance $g) => '<span class="font-semibold text-[#2A1E1B]">'.e($g->student?->user?->name ?? '-').'</span><span class="block text-[#6F635B] text-xs">'.e($g->student?->rayon?->name ?? '').'</span>')
                ->addColumn('teacher_name', fn (Guidance $g) => e($g->teacher?->user?->name ?? '-'))
                ->addColumn('status_badge', fn (Guidance $g) => '<span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-[#AEC4D4]/50">'.e(strtoupper(str_replace('_', ' ', $g->status))).'</span>')
                ->filterColumn('student_info', fn ($gq, $kw) => $gq->whereHas('student.user', fn ($uq) => $uq->where('name', 'like', "%{$kw}%")))
                ->rawColumns(['student_info', 'status_badge'])
                ->make(true);
        }

        return view('admin.recap', compact('tab', 'status'));
    }

    /**
     * Menampilkan dashboard ringkasan utama Admin Sekolah.
     */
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

    /**
     * Menampilkan dashboard ringkasan Siswa (cerita aktif, selesai, dan jadwal mendatang).
     */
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

    /**
     * Menampilkan dashboard ringkasan Guru BK / Konselor.
     */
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

    /**
     * Menampilkan dashboard ringkasan Guru Rayon / Guru Umum.
     */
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

    /**
     * Menampilkan daftar akun guru/konselor yang masih menunggu persetujuan Admin (Yajra DataTables).
     */
    public function approvals(Request $request): View|JsonResponse
    {
        $query = User::with(['teacher', 'counselor', 'registrationToken'])
            ->where('status', 'pending')
            ->when($request->string('role')->trim()->value(), fn ($q, $r) => $q->where('role', $r));

        if ($request->ajax()) {
            return DataTables::of($query)
                ->addColumn('user_info', fn (User $u) => '<p class="font-semibold text-[#2A1E1B]">'.e($u->name).'</p><p class="text-xs text-[#6F635B]">'.e($u->email ?? '-').'</p>')
                ->addColumn('role_badge', fn (User $u) => '<span class="px-2.5 py-1 rounded-full bg-[#AEC4D4]/50 text-xs font-semibold">'.e(ucfirst($u->role)).'</span>')
                ->addColumn('nip_identifier', fn (User $u) => e(($u->teacher?->nip ?? $u->counselor?->nip ?? '-').' / '.$u->identifier))
                ->addColumn('token_hint', fn (User $u) => e($u->registrationToken?->token_hint ?? '-'))
                ->addColumn('action', function (User $u) {
                    return '<form method="POST" action="'.route('admin.approvals.approve', $u).'" class="inline">'
                        .'<input type="hidden" name="_token" value="'.csrf_token().'">'
                        .'<input type="hidden" name="_method" value="PATCH">'
                        .'<button type="submit" class="px-3.5 py-1.5 rounded-xl bg-[#790D16] text-white text-xs font-semibold cursor-pointer">Setujui</button>'
                        .'</form> '
                        .'<form method="POST" action="'.route('admin.approvals.reject', $u).'" class="inline">'
                        .'<input type="hidden" name="_token" value="'.csrf_token().'">'
                        .'<input type="hidden" name="_method" value="PATCH">'
                        .'<button type="submit" class="px-3.5 py-1.5 rounded-xl border border-[#E5D3AF] text-xs font-semibold text-[#790D16] cursor-pointer">Tolak</button>'
                        .'</form>';
                })
                ->filterColumn('user_info', fn ($q, $kw) => $q->where('name', 'like', "%{$kw}%")->orWhere('email', 'like', "%{$kw}%"))
                ->rawColumns(['user_info', 'role_badge', 'action'])
                ->make(true);
        }

        return view('admin.approvals');
    }

    /**
     * Menyetujui akun guru/konselor menjadi active dan mencatat admin yang menyetujui.
     */
    public function approveUser(User $user): RedirectResponse
    {
        $user->update([
            'status' => 'active',
            'approved_by' => Auth::id(),
            'rejection_reason' => null,
        ]);

        return back()->with('status', "Akun {$user->name} berhasil disetujui.");
    }

    /**
     * Menolak akun guru/konselor menjadi rejected beserta alasan penolakan.
     */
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

    public function students(Request $request): View|JsonResponse
    {
        $query = Student::with(['user', 'major', 'rayon']);

        if ($grade = $request->string('grade_level')->trim()->value()) {
            $query->where('grade_level', $grade);
        }

        if ($majorId = $request->integer('major_id')) {
            $query->where('major_id', $majorId);
        }

        if ($rayonId = $request->integer('rayon_id')) {
            $query->where('rayon_id', $rayonId);
        }

        if ($request->ajax()) {
            return DataTables::of($query)
                ->addColumn('student_info', fn (Student $st) => '<p class="font-semibold text-[#2A1E1B]">'.e($st->user?->name ?? '-').'</p><p class="text-xs text-[#6F635B]">'.e($st->user?->email ?? '-').'</p>')
                ->addColumn('grade', fn (Student $st) => 'Kelas '.e($st->grade_level))
                ->addColumn('major_code', fn (Student $st) => e($st->major?->code ?? '-'))
                ->addColumn('rayon_name', fn (Student $st) => e($st->rayon?->name ?? '-'))
                ->addColumn('phone_num', fn (Student $st) => e($st->phone ?? '-'))
                ->filterColumn('student_info', fn ($q, $kw) => $q->whereHas('user', fn ($uq) => $uq->where('name', 'like', "%{$kw}%")->orWhere('email', 'like', "%{$kw}%")))
                ->rawColumns(['student_info'])
                ->make(true);
        }

        $majors = Major::orderBy('name')->get();
        $rayons = Rayon::orderBy('name')->get();

        return view('admin.students', compact('majors', 'rayons'));
    }

    public function teachers(Request $request): View|JsonResponse
    {
        $query = Teacher::with(['user', 'rayons']);

        if ($status = $request->string('status')->trim()->value()) {
            $query->whereHas('user', fn ($uq) => $uq->where('status', $status));
        }

        if ($request->ajax()) {
            return DataTables::of($query)
                ->addColumn('teacher_name', fn (Teacher $t) => '<span class="font-semibold text-[#2A1E1B]">'.e($t->user?->name ?? '-').'</span>')
                ->addColumn('subject_position', fn (Teacher $t) => e(($t->subject ?? '-').' · '.($t->position ?? '-')))
                ->addColumn('rayon_names', fn (Teacher $t) => e($t->rayons->pluck('name')->implode(', ') ?: '-'))
                ->addColumn('status_badge', fn (Teacher $t) => '<span class="px-2.5 py-1 rounded-full bg-[#AEC4D4]/50 text-xs font-semibold">'.e(strtoupper($t->user?->status ?? '-')).'</span>')
                ->filterColumn('teacher_name', fn ($q, $kw) => $q->whereHas('user', fn ($uq) => $uq->where('name', 'like', "%{$kw}%")))
                ->rawColumns(['teacher_name', 'status_badge'])
                ->make(true);
        }

        return view('admin.teachers');
    }

    public function counselors(Request $request): View|JsonResponse
    {
        $query = Counselor::with(['user'])->withCount('stories');

        if ($request->filled('is_available')) {
            $query->where('is_available', $request->boolean('is_available'));
        }

        if ($request->ajax()) {
            return DataTables::of($query)
                ->addColumn('counselor_info', fn (Counselor $c) => '<p class="font-semibold text-[#2A1E1B]">'.e($c->user?->name ?? '-').'</p><p class="text-xs text-[#6F635B]">NIP: '.e($c->nip).'</p>')
                ->addColumn('cases_count', fn (Counselor $c) => e($c->stories_count).' aduan')
                ->addColumn('availability_badge', fn (Counselor $c) => '<span class="px-2.5 py-1 rounded-full bg-[#AEC4D4]/50 text-xs font-semibold">'.($c->is_available ? 'Tersedia' : 'Tidak Tersedia').'</span>')
                ->addColumn('action', function (Counselor $c) {
                    return '<form method="POST" action="'.route('admin.counselors.toggle', $c).'">'
                        .'<input type="hidden" name="_token" value="'.csrf_token().'">'
                        .'<input type="hidden" name="_method" value="PATCH">'
                        .'<button type="submit" class="px-3 py-1.5 rounded-xl border border-[#E5D3AF] text-xs font-semibold hover:bg-[#E5D3AF]/40 cursor-pointer">Ubah Status</button>'
                        .'</form>';
                })
                ->filterColumn('counselor_info', fn ($q, $kw) => $q->where('nip', 'like', "%{$kw}%")->orWhereHas('user', fn ($uq) => $uq->where('name', 'like', "%{$kw}%")))
                ->rawColumns(['counselor_info', 'availability_badge', 'action'])
                ->make(true);
        }

        return view('admin.counselors');
    }

    public function toggleCounselorAvailability(Counselor $counselor): RedirectResponse
    {
        $counselor->update(['is_available' => ! $counselor->is_available]);

        return back()->with('status', 'Status ketersediaan konselor diperbarui.');
    }

    /**
     * Menampilkan halaman pengelolaan Master Data (Rayon, Jurusan, Kategori, Token, dan Pengaturan).
     */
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

    /**
     * Membuat token registrasi baru untuk peran tertentu dan menonaktifkan token lama di peran yang sama.
     */
    public function storeToken(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'role' => ['required', 'in:rayon,counselor,teacher'],
            'description' => ['nullable', 'string', 'max:255'],
            'expires_at' => ['nullable', 'date'],
        ]);

        $plainToken = strtoupper($validated['role']).'-'.Str::upper(Str::random(10));

        // Deactivate previous active tokens for the same role so old tokens are no longer valid
        RegistrationToken::where('role', $validated['role'])
            ->where('is_active', true)
            ->update(['is_active' => false]);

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
