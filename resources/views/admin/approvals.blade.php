@extends('layouts.app')

@section('title', 'Persetujuan Guru — SudutCerita')
@section('breadcrumb', 'Admin / Persetujuan Guru')

@section('content')
<div class="flex flex-wrap items-center justify-between gap-4">
    <div>
        <h1 class="text-2xl font-bold text-[#2A1E1B]">Persetujuan Akun Guru & Konselor</h1>
        <p class="text-sm text-[#6F635B]">Verifikasi pendaftar Guru Rayon dan Guru BK sebelum mengaktifkan akun.</p>
    </div>
    <form method="GET" action="{{ route('admin.approvals.index') }}" class="flex gap-2">
        <select name="role" class="px-3.5 py-2 rounded-xl bg-white border border-[#E5D3AF] text-sm">
            <option value="">Semua Peran</option>
            <option value="rayon" @selected(request('role') === 'rayon')>Guru Rayon</option>
            <option value="counselor" @selected(request('role') === 'counselor')>Guru BK</option>
        </select>
        <button type="submit" class="px-4 py-2 rounded-xl bg-[#790D16] text-white text-xs font-semibold cursor-pointer">Filter</button>
    </form>
</div>

<div class="bg-[#FAF6EE] border border-[#E5D3AF] rounded-3xl p-6">
    @if ($pendingUsers->isEmpty())
        <div class="py-12 text-center bg-[#E5D3AF]/30 rounded-2xl border border-dashed border-[#E5D3AF]">
            <p class="text-sm font-semibold text-[#2A1E1B]">Tidak ada pengajuan akun guru yang menunggu persetujuan.</p>
        </div>
    @else
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="text-xs uppercase text-[#6F635B] border-b border-[#E5D3AF]">
                    <tr>
                        <th class="pb-3 font-semibold">Nama & Email</th>
                        <th class="pb-3 font-semibold">Peran</th>
                        <th class="pb-3 font-semibold">NIP / Identifier</th>
                        <th class="pb-3 font-semibold">Token Digunakan</th>
                        <th class="pb-3 text-right font-semibold">Keputusan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#E5D3AF]/60">
                    @foreach ($pendingUsers as $u)
                        <tr>
                            <td class="py-3.5">
                                <p class="font-semibold text-[#2A1E1B]">{{ $u->name }}</p>
                                <p class="text-xs text-[#6F635B]">{{ $u->email ?? '-' }}</p>
                            </td>
                            <td class="py-3.5">
                                <span class="px-2.5 py-1 rounded-full bg-[#AEC4D4]/50 text-xs font-semibold">{{ ucfirst($u->role) }}</span>
                            </td>
                            <td class="py-3.5 text-xs text-[#2A1E1B]">
                                {{ $u->teacher?->nip ?? $u->counselor?->nip ?? '-' }} / {{ $u->identifier }}
                            </td>
                            <td class="py-3.5 text-xs text-[#6F635B]">{{ $u->registrationToken?->token_hint ?? '-' }}</td>
                            <td class="py-3.5 text-right space-x-2">
                                <form method="POST" action="{{ route('admin.approvals.approve', $u) }}" class="inline">
                                    @csrf @method('PATCH')
                                    <button type="submit" class="px-3.5 py-1.5 rounded-xl bg-[#790D16] text-white text-xs font-semibold cursor-pointer">Setujui</button>
                                </form>
                                <form method="POST" action="{{ route('admin.approvals.reject', $u) }}" class="inline">
                                    @csrf @method('PATCH')
                                    <button type="submit" class="px-3.5 py-1.5 rounded-xl border border-[#E5D3AF] text-xs font-semibold text-[#790D16] cursor-pointer">Tolak</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="mt-5">{{ $pendingUsers->links() }}</div>
    @endif
</div>
@endsection
