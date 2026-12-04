<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard — SudutCerita')</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.8/css/jquery.dataTables.min.css" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-[#F5EFE1] text-[#2A1E1B] font-sans antialiased">
@php
    $user = auth()->user();
    $roleLabel = match ($user->role) {
        'admin' => 'Admin Sekolah',
        'counselor' => 'Guru BK',
        'rayon' => 'Guru Rayon',
        'teacher' => 'Guru Umum',
        default => 'Siswa',
    };
    $dashboardRoute = match ($user->role) {
        'admin' => route('admin.dashboard'),
        'counselor' => route('counselor.dashboard'),
        'rayon', 'teacher' => route('teacher.dashboard'),
        default => route('student.dashboard'),
    };
    $navClass = fn (bool $active): string => $active
        ? 'flex items-center gap-3 px-4 py-2.5 rounded-full font-semibold bg-[#790D16] text-white shadow-sm transition'
        : 'flex items-center gap-3 px-4 py-2.5 rounded-full font-medium text-[#790D16] hover:bg-[#F5EFE1]/60 transition';
@endphp

<div class="min-h-screen flex flex-col lg:flex-row">
    {{-- Sidebar (#E5D3AF matching Figma) --}}
    <aside class="no-print w-full lg:w-64 shrink-0 bg-[#E5D3AF] border-b lg:border-b-0 lg:border-r border-[#D6C197] flex flex-col justify-between p-5">
        <div class="space-y-6">
            {{-- Brand --}}
            <a href="{{ $dashboardRoute }}" class="flex items-center gap-3 px-1">
                <img src="{{ asset('images/sudutcerita-logo.jpg') }}" alt="SudutCerita" class="w-11 h-11 rounded-xl object-cover border border-[#FAF6EE] bg-white">
                <span class="text-lg font-bold tracking-tight text-[#790D16]">SudutCerita</span>
            </a>

            {{-- School & Role Badge --}}
            <div class="px-1 pb-3 border-b border-[#790D16]/15">
                <p class="text-xs font-bold text-[#790D16]">SMK Wikrama Bogor</p>
                <span class="inline-flex items-center mt-1 px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-[#FAF6EE] text-[#790D16]">
                    {{ $roleLabel }}
                </span>
            </div>

            {{-- Navigation by Role --}}
            <nav class="space-y-1.5 text-sm">
                <a href="{{ $dashboardRoute }}" class="{{ $navClass(request()->routeIs('*.dashboard')) }}">
                    <span>Ringkasan</span>
                </a>

                @if ($user->isStudent())
                    <a href="{{ route('stories.index') }}"
                       class="{{ $navClass(request()->routeIs('stories.*')) }}">
                        <span>Cerita saya</span>
                    </a>
                    <a href="{{ route('counseling.index') }}"
                       class="{{ $navClass(request()->routeIs('counseling.*')) }}">
                        <span>Jadwal konseling</span>
                    </a>
                    <a href="{{ route('profile.show') }}"
                       class="{{ $navClass(request()->routeIs('profile.*')) }}">
                        <span>Profil saya</span>
                    </a>

                @elseif ($user->isCounselor())
                    <a href="{{ route('stories.index') }}"
                       class="{{ $navClass(request()->routeIs('stories.*')) }}">
                        <span>Keluhan masuk</span>
                    </a>
                    <a href="{{ route('follow-ups.index') }}"
                       class="{{ $navClass(request()->routeIs('follow-ups.*')) }}">
                        <span>Tindak lanjut</span>
                    </a>
                    <a href="{{ route('counseling.index') }}"
                       class="{{ $navClass(request()->routeIs('counseling.*')) }}">
                        <span>Jadwal konseling</span>
                    </a>
                    <a href="{{ route('guidances.index') }}"
                       class="{{ $navClass(request()->routeIs('guidances.*')) }}">
                        <span>Laporan guru</span>
                    </a>
                    <a href="{{ route('profile.show') }}"
                       class="{{ $navClass(request()->routeIs('profile.*')) }}">
                        <span>Profil</span>
                    </a>

                @elseif ($user->isRayon())
                    <a href="{{ route('teacher.students') }}"
                       class="{{ $navClass(request()->routeIs('teacher.students')) }}">
                        <span>Siswa rayon</span>
                    </a>
                    <a href="{{ route('stories.index') }}"
                       class="{{ $navClass(request()->routeIs('stories.*')) }}">
                        <span>Cerita siswa</span>
                    </a>
                    <a href="{{ route('guidances.index') }}"
                       class="{{ $navClass(request()->routeIs('guidances.index')) }}">
                        <span>Bimbingan</span>
                    </a>
                    <a href="{{ route('guidances.create') }}"
                       class="{{ $navClass(request()->routeIs('guidances.create')) }}">
                        <span>Lapor murid</span>
                    </a>
                    <a href="{{ route('profile.show') }}"
                       class="{{ $navClass(request()->routeIs('profile.*')) }}">
                        <span>Profil</span>
                    </a>

                @elseif ($user->isTeacherGeneral())
                    <a href="{{ route('guidances.create') }}"
                       class="{{ $navClass(request()->routeIs('guidances.create')) }}">
                        <span>Lapor murid</span>
                    </a>
                    <a href="{{ route('guidances.index') }}"
                       class="{{ $navClass(request()->routeIs('guidances.index')) }}">
                        <span>Riwayat laporan</span>
                    </a>
                    <a href="{{ route('profile.show') }}"
                       class="{{ $navClass(request()->routeIs('profile.*')) }}">
                        <span>Profil</span>
                    </a>

                @elseif ($user->isAdmin())
                    <a href="{{ route('admin.approvals.index') }}"
                       class="{{ $navClass(request()->routeIs('admin.approvals.*')) }}">
                        <span>Persetujuan guru</span>
                    </a>
                    <a href="{{ route('admin.students.index') }}"
                       class="{{ $navClass(request()->routeIs('admin.students.*')) }}">
                        <span>Data siswa</span>
                    </a>
                    <a href="{{ route('admin.teachers.index') }}"
                       class="{{ $navClass(request()->routeIs('admin.teachers.*')) }}">
                        <span>Data guru</span>
                    </a>
                    <a href="{{ route('admin.counselors.index') }}"
                       class="{{ $navClass(request()->routeIs('admin.counselors.*')) }}">
                        <span>Data konselor</span>
                    </a>
                    <a href="{{ route('admin.recap.index') }}"
                       class="{{ $navClass(request()->routeIs('admin.recap.*')) }}">
                        <span>Rekapitulasi Layanan</span>
                    </a>
                    <a href="{{ route('admin.master.index') }}"
                       class="{{ $navClass(request()->routeIs('admin.master.*')) }}">
                        <span>Rayon, Jurusan & Token</span>
                    </a>
                    <a href="{{ route('profile.show') }}"
                       class="{{ $navClass(request()->routeIs('profile.*')) }}">
                        <span>Profil</span>
                    </a>
                @endif
            </nav>
        </div>

        {{-- Logout --}}
        <div class="pt-6 mt-6 border-t border-[#790D16]/15">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="w-full flex items-center gap-2 px-4 py-2.5 rounded-full text-sm font-semibold text-[#790D16] hover:bg-[#790D16]/10 transition cursor-pointer">
                    <span>Keluar</span>
                </button>
            </form>
        </div>
    </aside>

    {{-- Workspace --}}
    <div class="flex-1 flex flex-col min-w-0">
        {{-- Top Pill Header --}}
        <header class="no-print px-6 lg:px-8 pt-6">
            <div class="bg-[#FAF6EE] border border-[#E5D3AF] rounded-full px-6 py-3 flex flex-wrap items-center justify-between gap-4">
                <div class="text-xs sm:text-sm font-medium text-[#6F635B]">
                    @yield('breadcrumb', 'Ruang ' . $roleLabel . ' / Ringkasan')
                </div>
                <div class="flex items-center gap-4 text-xs sm:text-sm text-[#6F635B]">
                    <span>{{ now()->translatedFormat('l, d F Y') }}</span>
                    <span class="font-semibold text-[#790D16]">{{ $user->name }}</span>
                </div>
            </div>
        </header>

        {{-- Main Content --}}
        <main class="flex-1 px-6 lg:px-8 py-6 space-y-6">
            @if (session('status'))
                <div class="no-print p-4 rounded-2xl bg-[#AEC4D4]/30 border border-[#AEC4D4] text-sm font-medium text-[#2A1E1B]">
                    {{ session('status') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="no-print p-4 rounded-2xl bg-[#790D16]/10 border border-[#790D16]/30 text-sm text-[#790D16] space-y-1">
                    @foreach ($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            @yield('content')
        </main>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
@stack('scripts')
</body>
</html>
