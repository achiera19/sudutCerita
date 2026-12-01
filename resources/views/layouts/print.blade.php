<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Laporan — SudutCerita')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-white text-[#2A1E1B] font-sans antialiased p-8">
    <div class="max-w-5xl mx-auto">
        <div class="no-print mb-6 flex items-center justify-between pb-4 border-b border-[#E5D3AF]">
            <a href="{{ url()->previous() }}" class="px-4 py-2 rounded-xl border border-[#E5D3AF] bg-[#F5EFE1] text-sm font-medium text-[#2A1E1B]">
                ← Kembali
            </a>
            <button onclick="window.print()" class="px-5 py-2.5 rounded-xl bg-[#790D16] text-white text-sm font-semibold hover:bg-[#5E0A11] cursor-pointer">
                Cetak / Simpan PDF
            </button>
        </div>

        <div class="flex items-center justify-between border-b-2 border-[#790D16] pb-4 mb-6">
            <div class="flex items-center gap-3">
                <img src="{{ asset('images/sudutcerita-logo.jpg') }}" alt="SudutCerita" class="w-12 h-12 rounded-xl object-cover">
                <div>
                    <h1 class="text-xl font-bold text-[#2A1E1B]">SudutCerita — Laporan Resmi</h1>
                    <p class="text-xs text-[#6F635B]">Platform Bimbingan & Konseling Sekolah</p>
                </div>
            </div>
            <div class="text-right text-xs text-[#6F635B]">
                <p>Dicetak: {{ now()->format('d/m/Y H:i') }}</p>
                <p>Oleh: {{ auth()->user()->name }}</p>
            </div>
        </div>

        @yield('content')
    </div>
</body>
</html>
