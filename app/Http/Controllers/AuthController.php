<?php

namespace App\Http\Controllers;

use App\Models\Major;
use App\Models\Rayon;
use App\Services\RegistrationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

/**
 * Mengelola autentikasi (login, logout), registrasi siswa & guru/konselor, serta halaman profil.
 */
class AuthController extends Controller
{
    public function __construct(
        private RegistrationService $registrationService,
    ) {}

    /**
     * Menampilkan halaman login (atau mengarahkan ke dashboard jika sudah login).
     */
    public function showLogin(): View|RedirectResponse
    {
        if (Auth::check()) {
            return $this->redirectByRole(Auth::user());
        }

        return view('auth.login');
    }

    /**
     * Memproses login menggunakan NIS, NIP (identifier), atau Email dan mengecek status aktif akun.
     */
    public function login(Request $request): RedirectResponse
    {
        $request->validate([
            'identifier' => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        $identifier = $request->input('identifier');
        $remember = $request->boolean('remember');

        // Try identifier field, then email field
        $credentialSets = [
            ['identifier' => $identifier, 'password' => $request->input('password')],
            ['email' => $identifier, 'password' => $request->input('password')],
        ];

        foreach ($credentialSets as $credentials) {
            if (Auth::attempt($credentials, $remember)) {
                $user = Auth::user();

                if (! $user->isActive()) {
                    Auth::logout();

                    $message = match ($user->status) {
                        'pending' => 'Akun Anda masih menunggu persetujuan admin.',
                        'rejected' => 'Akun Anda ditolak. Alasan: '.($user->rejection_reason ?? '-'),
                        default => 'Akun Anda tidak aktif.',
                    };

                    return back()->withErrors(['identifier' => $message])->onlyInput('identifier');
                }

                $request->session()->regenerate();

                return $this->redirectByRole($user);
            }
        }

        return back()->withErrors([
            'identifier' => 'Email / NIS / NIP atau kata sandi yang Anda masukkan salah.',
        ])->onlyInput('identifier');
    }

    /**
     * Mengeluarkan user dari sesi login dan mereset token sesi.
     */
    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('status', 'Anda telah berhasil keluar dari akun.');
    }

    /**
     * Menampilkan form pendaftaran siswa beserta daftar jurusan dan rayon.
     */
    public function showRegister(): View|RedirectResponse
    {
        if (Auth::check()) {
            return $this->redirectByRole(Auth::user());
        }

        $majors = Major::orderBy('name')->get();
        $rayons = Rayon::orderBy('name')->get();

        return view('auth.register', compact('majors', 'rayons'));
    }

    /**
     * Memvalidasi dan menyimpan pendaftaran siswa baru (NIS otomatis menjadi identifier login).
     */
    public function register(Request $request): RedirectResponse
    {
        $hasRayons = Rayon::exists();

        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'nis' => ['required', 'string', 'max:30', 'unique:students,nis', 'unique:users,identifier'],
            'email' => [
                'nullable', 'string', 'email', 'max:100', 'unique:users,email',
            ],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'grade_level' => ['required', 'string', 'max:20'],
            'major_id' => ['nullable', 'exists:majors,id'],
            'rayon_id' => $hasRayons ? ['required', 'exists:rayons,id'] : ['nullable'],
            'terms' => ['accepted'],
        ], [
            'nis.unique' => 'NIS ini sudah terdaftar pada akun lain. Gunakan NIS yang berbeda.',
        ]);

        // Identifier = NIS (used for login)
        $data['identifier'] = $data['nis'];

        $this->registrationService->registerStudent($data);

        return redirect()->route('login')->with('status', 'Akun berhasil dibuat! Silakan masuk dengan NIS dan kata sandi Anda.');
    }

    /**
     * Menampilkan form pendaftaran Guru Rayon, Guru Umum, dan Konselor BK.
     */
    public function showTeacherRegister(): View|RedirectResponse
    {
        if (Auth::check()) {
            return $this->redirectByRole(Auth::user());
        }

        $rayons = Rayon::orderBy('name')->get();

        return view('auth.register-teacher', compact('rayons'));
    }

    /**
     * Memvalidasi token registrasi & data guru/konselor, lalu menyimpan akun dengan status pending.
     */
    public function registerTeacher(Request $request): RedirectResponse
    {
        $role = $request->input('role');

        $rules = [
            'role' => ['required', 'in:rayon,counselor,teacher'],
            'name' => ['required', 'string', 'max:100'],
            'nip' => ['required', 'string', 'max:30'],
            'email' => ['nullable', 'string', 'email', 'max:100', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'phone' => ['nullable', 'string', 'max:20'],
            'terms' => ['accepted'],
        ];

        if ($role === 'teacher') {
            $rules['token'] = ['required', 'string'];
            $rules['nip'] = ['required', 'string', 'max:30', 'unique:teachers,nip', 'unique:users,identifier'];
            $rules['subject'] = ['nullable', 'string', 'max:100'];
            $rules['position'] = ['nullable', 'string', 'max:100'];
        } elseif ($role === 'rayon') {
            $rules['token'] = ['required', 'string'];
            $rules['nip'] = ['required', 'string', 'max:30', 'unique:teachers,nip', 'unique:users,identifier'];
            $rules['subject'] = ['nullable', 'string', 'max:100'];
            $rules['position'] = ['nullable', 'string', 'max:100'];
            $rules['rayon_id'] = ['required', 'exists:rayons,id'];
        } else {
            // counselor
            $rules['token'] = ['required', 'string'];
            $rules['nip'] = ['required', 'string', 'max:30', 'unique:counselors,nip', 'unique:users,identifier'];
        }

        $data = $request->validate($rules, [
            'nip.unique' => 'NIP ini sudah terdaftar pada akun lain. Gunakan NIP yang berbeda.',
        ]);

        // Identifier = NIP for teachers/counselors
        $data['identifier'] = $data['nip'];

        if ($role === 'teacher') {
            $this->registrationService->registerGeneralTeacher($data);
        } elseif ($role === 'rayon') {
            $this->registrationService->registerRayonTeacher($data);
        } else {
            $this->registrationService->registerCounselor($data);
        }

        $statusMsg = $role === 'teacher'
            ? 'Pendaftaran Guru Umum berhasil! Akun Anda berstatus menunggu persetujuan Admin.'
            : 'Pendaftaran berhasil dikirim! Akun Anda berstatus menunggu persetujuan Admin.';

        return redirect()->route('login')->with('status', $statusMsg);
    }

    /**
     * Menampilkan halaman profil pengguna yang sedang login.
     */
    public function showProfile(): View
    {
        $user = Auth::user()->load(['student.major', 'student.rayon', 'teacher.rayons', 'counselor']);

        return view('profile.show', compact('user'));
    }

    /**
     * Memperbarui nama, email, dan nomor telepon pada profil pengguna.
     */
    public function updateProfile(Request $request): RedirectResponse
    {
        $user = Auth::user();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['nullable', 'string', 'email', 'max:100', 'unique:users,email,'.$user->id],
            'phone' => ['nullable', 'string', 'max:20'],
        ]);

        $user->update([
            'name' => $validated['name'],
            'email' => $validated['email'] ?? null,
        ]);

        if ($user->isStudent() && $user->student) {
            $user->student->update(['phone' => $validated['phone'] ?? null]);
        } elseif (($user->isRayon() || $user->isTeacher()) && $user->teacher) {
            $user->teacher->update(['phone' => $validated['phone'] ?? null]);
        } elseif ($user->isCounselor() && $user->counselor) {
            $user->counselor->update(['phone' => $validated['phone'] ?? null]);
        }

        return back()->with('status', 'Profil berhasil diperbarui.');
    }

    private function redirectByRole($user): RedirectResponse
    {
        return match ($user->role) {
            'admin' => redirect()->route('admin.dashboard'),
            'counselor' => redirect()->route('counselor.dashboard'),
            'rayon', 'teacher', 'teacher_general' => redirect()->route('teacher.dashboard'),
            default => redirect()->route('student.dashboard'),
        };
    }
}
