<?php

namespace App\Http\Controllers;

use App\Models\Counselor;
use App\Models\Story;
use App\Models\StoryCategory;
use App\Models\StoryFollowUp;
use App\Models\StoryResponse;
use App\Services\RegistrationService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Yajra\DataTables\Facades\DataTables;

/**
 * Mengelola cerita/aduan siswa, tanggapan percakapan, tindak lanjut kasus, serta laporan CSV & Print/PDF.
 */
class StoryController extends Controller
{
    public function __construct(
        private RegistrationService $registrationService,
    ) {}

    /**
     * Menampilkan daftar cerita sesuai peran (Yajra DataTables JSON saat AJAX, atau view Blade).
     */
    public function index(Request $request): View|JsonResponse
    {
        $user = Auth::user();

        $query = Story::with(['student.user', 'student.rayon', 'student.major', 'counselor.user', 'category'])
            ->withCount(['responses', 'attachments', 'followUps']);

        if ($user->isStudent() && $user->student) {
            $query->where('student_id', $user->student->id);
        } elseif ($user->isRayon()) {
            $rayonIds = $user->teacher ? $user->teacher->rayons()->pluck('id') : collect();
            $query->where('is_anonymous', false)
                ->whereHas('student', fn ($sq) => $sq->whereIn('rayon_id', $rayonIds));
        } elseif (! $user->isCounselor() && ! $user->isAdmin()) {
            abort(403);
        }

        if ($status = $request->string('status')->trim()->value()) {
            $query->where('status', $status);
        }

        if ($categoryId = $request->integer('category_id')) {
            $query->where('category_id', $categoryId);
        }

        if ($request->boolean('replies')) {
            $query->has('responses');
        }

        if ($request->ajax()) {
            return DataTables::of($query)
                ->addColumn('story_title', function (Story $story) {
                    return '<p class="font-semibold text-[#2A1E1B]">'.e($story->title).'</p>'
                        .'<p class="text-xs text-[#6F635B]">'.e($story->responses_count).' tanggapan · '.e($story->attachments_count).' lampiran</p>';
                })
                ->addColumn('student_name', function (Story $story) use ($user) {
                    if ($story->is_anonymous && ! $user->isStudent()) {
                        return '<span class="italic text-[#6F635B]">Anonim</span>';
                    }

                    return e($story->student?->user?->name ?? '-');
                })
                ->addColumn('category_name', fn (Story $story) => e($story->category?->name ?? 'Umum'))
                ->addColumn('created_date', fn (Story $story) => e($story->created_at?->format('d M Y') ?? '-'))
                ->addColumn('status_badge', function (Story $story) {
                    $label = strtoupper(str_replace('_', ' ', $story->status));

                    return '<span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-[#AEC4D4]/50 text-[#2A1E1B]">'.e($label).'</span>';
                })
                ->addColumn('action', fn (Story $story) => '<a href="'.route('stories.show', $story).'" class="text-xs font-semibold text-[#790D16] hover:underline">Buka Detail →</a>')
                ->filterColumn('story_title', fn ($q, $kw) => $q->where('title', 'like', "%{$kw}%")->orWhere('content', 'like', "%{$kw}%"))
                ->filterColumn('student_name', fn ($q, $kw) => $q->where('is_anonymous', false)->whereHas('student.user', fn ($uq) => $uq->where('name', 'like', "%{$kw}%")))
                ->orderColumn('story_title', 'title $1')
                ->orderColumn('created_date', 'created_at $1')
                ->rawColumns(['story_title', 'student_name', 'status_badge', 'action'])
                ->make(true);
        }

        $stories = $query->latest()->paginate(10)->withQueryString();
        $categories = StoryCategory::orderBy('name')->get();

        return view('stories.index', compact('stories', 'categories'));
    }

    /**
     * Menampilkan form penulisan cerita/aduan baru untuk siswa.
     */
    public function create(): View
    {
        $categories = StoryCategory::orderBy('name')->get();
        $counselors = Counselor::with('user')->where('is_available', true)->get();

        return view('stories.create', compact('categories', 'counselors'));
    }

    /**
     * Memvalidasi, mengunggah lampiran, dan menyimpan cerita baru melalui transaksi database.
     */
    public function store(Request $request): RedirectResponse
    {
        $user = Auth::user();
        $student = $user->student;

        if (! $student) {
            return back()->withErrors(['student' => 'Profil siswa tidak ditemukan.']);
        }

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:150'],
            'content' => ['required', 'string'],
            'category_id' => ['nullable', 'exists:story_categories,id'],
            'counselor_id' => ['nullable', 'exists:counselors,id'],
            'is_anonymous' => ['nullable', 'boolean'],
            'attachments' => ['nullable', 'array', 'max:5'],
            'attachments.*' => ['file', 'max:5120', 'mimes:jpg,jpeg,png,pdf,doc,docx'],
        ]);

        $attachmentsData = [];
        if ($request->hasFile('attachments')) {
            foreach ($request->file('attachments') as $file) {
                $path = $file->store('story-attachments', 'public');
                $attachmentsData[] = [
                    'file_name' => $file->getClientOriginalName(),
                    'file_path' => $path,
                    'file_type' => $file->getClientMimeType(),
                ];
            }
        }

        $story = $this->registrationService->submitStory([
            'student_id' => $student->id,
            'counselor_id' => $validated['counselor_id'] ?? null,
            'category_id' => $validated['category_id'] ?? null,
            'title' => $validated['title'],
            'content' => $validated['content'],
            'is_anonymous' => $request->boolean('is_anonymous'),
            'attachments' => $attachmentsData,
        ]);

        return redirect()->route('stories.show', $story)->with('status', 'Cerita/aduan berhasil dikirim.');
    }

    /**
     * Menampilkan detail cerita, lampiran, percakapan tanggapan, dan riwayat tindak lanjut.
     */
    public function show(Story $story): View
    {
        $user = Auth::user();

        if ($user->isStudent() && $user->student?->id !== $story->student_id) {
            abort(403);
        }

        if ($user->isRayon()) {
            $story->loadMissing('student');
            $rayonIds = $user->teacher ? $user->teacher->rayons()->pluck('id') : collect();
            if ($story->is_anonymous || ! $rayonIds->contains($story->student?->rayon_id)) {
                abort(403);
            }
        } elseif ($user->isTeacherGeneral()) {
            abort(403);
        }

        $story->load([
            'student.user',
            'student.major',
            'student.rayon',
            'counselor.user',
            'category',
            'attachments',
            'responses.sender',
            'followUps.counselor.user',
            'counselingSchedules.counselor.user',
        ]);

        $counselors = Counselor::with('user')->where('is_available', true)->get();

        return view('stories.show', compact('story', 'counselors'));
    }

    /**
     * Menyimpan balasan pesan (observer otomatis mengubah status pending -> in_review jika pengirimnya Konselor).
     */
    public function reply(Request $request, Story $story): RedirectResponse
    {
        $user = Auth::user();

        if ($user->isStudent() && $user->student?->id !== $story->student_id) {
            abort(403);
        }

        if ($user->isRayon()) {
            $story->loadMissing('student');
            $rayonIds = $user->teacher ? $user->teacher->rayons()->pluck('id') : collect();
            if ($story->is_anonymous || ! $rayonIds->contains($story->student?->rayon_id)) {
                abort(403);
            }
        } elseif ($user->isTeacherGeneral()) {
            abort(403);
        }

        $validated = $request->validate([
            'message' => ['required', 'string'],
        ]);

        StoryResponse::create([
            'story_id' => $story->id,
            'sender_id' => $user->id,
            'message' => $validated['message'],
            'is_read' => false,
            'created_at' => now(),
        ]);

        return back()->with('status', 'Tanggapan berhasil dikirim.');
    }

    /**
     * Menugaskan konselor BK tertentu untuk menangani cerita.
     */
    public function assignCounselor(Request $request, Story $story): RedirectResponse
    {
        $validated = $request->validate([
            'counselor_id' => ['required', 'exists:counselors,id'],
        ]);

        $story->update(['counselor_id' => $validated['counselor_id']]);

        return back()->with('status', 'Konselor berhasil ditugaskan.');
    }

    /**
     * Memperbarui status penanganan cerita oleh Konselor BK.
     */
    public function updateStatus(Request $request, Story $story): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'in:pending,in_review,resolved,closed'],
        ]);

        $story->update(['status' => $validated['status']]);

        return back()->with('status', 'Status cerita berhasil diperbarui.');
    }

    /**
     * Menjadwalkan rencana tindak lanjut baru untuk suatu cerita oleh Konselor BK.
     */
    public function addFollowUp(Request $request, Story $story): RedirectResponse
    {
        $user = Auth::user();
        $counselorId = $user->counselor?->id ?? $request->input('counselor_id');

        $validated = $request->validate([
            'action_taken' => ['required', 'string'],
            'notes' => ['nullable', 'string'],
            'follow_up_date' => ['required', 'date'],
        ]);

        if (! $counselorId) {
            return back()->withErrors(['counselor' => 'Profil konselor diperlukan untuk membuat tindak lanjut.']);
        }

        StoryFollowUp::create([
            'story_id' => $story->id,
            'counselor_id' => $counselorId,
            'action_taken' => $validated['action_taken'],
            'notes' => $validated['notes'] ?? null,
            'status' => 'scheduled',
            'follow_up_date' => $validated['follow_up_date'],
            'created_at' => now(),
        ]);

        return back()->with('status', 'Tindak lanjut berhasil dijadwalkan.');
    }

    /**
     * Menandai tindak lanjut selesai (observer otomatis mengubah status cerita menjadi resolved).
     */
    public function completeFollowUp(StoryFollowUp $followUp): RedirectResponse
    {
        $followUp->update(['status' => 'completed']);

        return back()->with('status', 'Tindak lanjut selesai. Status aduan otomatis diperbarui menjadi resolved.');
    }

    /**
     * Mengekspor rekapitulasi aduan siswa ke format CSV.
     */
    public function reportCsv(Request $request): StreamedResponse
    {
        $stories = $this->filteredStories($request);
        $filename = 'rekap-aduan-siswa-'.now()->format('Ymd-His').'.csv';

        return response()->streamDownload(function () use ($stories) {
            $handle = fopen('php://output', 'w');
            fwrite($handle, "\xEF\xBB\xBF");
            fputcsv($handle, ['ID', 'Judul', 'Siswa', 'NIS', 'Kategori', 'Urgensi', 'Konselor', 'Status', 'Tanggal'], ';');

            foreach ($stories as $story) {
                fputcsv($handle, [
                    $story->id,
                    $story->title,
                    $story->is_anonymous ? 'Anonim' : ($story->student?->user?->name ?? '-'),
                    $story->is_anonymous ? '-' : ($story->student?->nis ?? '-'),
                    $story->category?->name ?? '-',
                    $story->category?->urgency_level ?? '-',
                    $story->counselor?->user?->name ?? 'Belum ditugaskan',
                    $story->status,
                    $story->created_at?->format('Y-m-d H:i'),
                ], ';');
            }

            fclose($handle);
        }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    /**
     * Menampilkan halaman siap cetak (Print/PDF) rekapitulasi aduan siswa.
     */
    public function reportPrint(Request $request): View
    {
        $stories = $this->filteredStories($request);

        return view('reports.stories-print', compact('stories'));
    }

    private function filteredStories(Request $request)
    {
        return Story::with(['student.user', 'counselor.user', 'category'])
            ->when($request->string('status')->trim()->value(), fn ($q, $s) => $q->where('status', $s))
            ->when($request->integer('category_id'), fn ($q, $c) => $q->where('category_id', $c))
            ->latest()
            ->get();
    }
}
