@extends('layouts.app')

@section('title', $story->title.' — SudutCerita')
@section('breadcrumb', 'Cerita / Detail')

@section('content')
<div class="space-y-6">
    <a href="{{ route('stories.index') }}" class="text-xs font-semibold text-[#6F635B] hover:text-[#790D16]">← Kembali ke Daftar</a>

    <div class="grid lg:grid-cols-3 gap-6">
        {{-- Main Story + Responses --}}
        <div class="lg:col-span-2 space-y-6">
            <div class="bg-[#FAF6EE] border border-[#E5D3AF] rounded-3xl p-6 sm:p-8 space-y-4">
                <div class="flex flex-wrap items-start justify-between gap-3">
                    <div>
                        <span class="px-3 py-1 rounded-full bg-[#AEC4D4]/50 text-xs font-semibold text-[#2A1E1B]">
                            {{ $story->category?->name ?? 'Umum' }}
                        </span>
                        <h1 class="text-2xl font-bold text-[#2A1E1B] mt-3">{{ $story->title }}</h1>
                        <p class="text-xs text-[#6F635B] mt-1">
                            Oleh: {{ ($story->is_anonymous && ! auth()->user()->isStudent()) ? 'Siswa Anonim' : ($story->student?->user?->name ?? '-') }}
                            · {{ $story->created_at?->format('d M Y, H:i') }}
                        </p>
                    </div>
                    <span class="px-3 py-1.5 rounded-full bg-[#790D16] text-white text-xs font-semibold">
                        {{ strtoupper(str_replace('_', ' ', $story->status)) }}
                    </span>
                </div>

                <div class="pt-4 border-t border-[#E5D3AF] text-sm leading-relaxed text-[#2A1E1B] whitespace-pre-line">
                    {{ $story->content }}
                </div>

                @if ($story->attachments->isNotEmpty())
                    <div class="pt-4 border-t border-[#E5D3AF]">
                        <p class="text-xs font-semibold text-[#6F635B] mb-2">Lampiran:</p>
                        <div class="flex flex-wrap gap-2">
                            @foreach ($story->attachments as $att)
                                <a href="{{ asset('storage/'.$att->file_path) }}" target="_blank"
                                   class="px-3 py-1.5 rounded-xl bg-[#E5D3AF]/50 text-xs font-medium text-[#2A1E1B] hover:bg-[#E5D3AF]">
                                    📎 {{ $att->file_name }}
                                </a>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>

            {{-- Conversation / Responses --}}
            <div class="bg-[#FAF6EE] border border-[#E5D3AF] rounded-3xl p-6 space-y-4">
                <h2 class="text-lg font-bold text-[#2A1E1B]">Percakapan & Tanggapan</h2>

                @if ($story->responses->isEmpty())
                    <p class="text-xs text-[#6F635B] py-4">Belum ada tanggapan pada cerita ini.</p>
                @else
                    <div class="space-y-3">
                        @foreach ($story->responses as $resp)
                            <div class="p-4 rounded-2xl {{ $resp->sender?->isCounselor() ? 'bg-[#AEC4D4]/25 border border-[#AEC4D4]' : 'bg-white border border-[#E5D3AF]' }}">
                                <div class="flex items-center justify-between text-xs text-[#6F635B] mb-1">
                                    <span class="font-semibold text-[#2A1E1B]">{{ $resp->sender?->name }} ({{ ucfirst($resp->sender?->role ?? '') }})</span>
                                    <span>{{ $resp->created_at?->format('d M Y H:i') }}</span>
                                </div>
                                <p class="text-sm text-[#2A1E1B]">{{ $resp->message }}</p>
                            </div>
                        @endforeach
                    </div>
                @endif

                @if (auth()->user()->isStudent() || auth()->user()->isCounselor())
                    <form method="POST" action="{{ route('stories.reply', $story) }}" class="pt-3 border-t border-[#E5D3AF] space-y-3">
                        @csrf
                        <textarea name="message" rows="3" required placeholder="Tulis balasan atau tanggapan..."
                                  class="w-full px-4 py-2.5 rounded-xl bg-white border border-[#E5D3AF] text-sm focus:outline-none focus:ring-2 focus:ring-[#790D16]"></textarea>
                        <button type="submit" class="px-5 py-2.5 rounded-xl bg-[#790D16] hover:bg-[#5E0A11] text-white text-xs font-semibold cursor-pointer">
                            Kirim Tanggapan
                        </button>
                    </form>
                @endif
            </div>
        </div>

        {{-- Right Sidebar: Actions & Follow-Ups --}}
        <div class="space-y-6">
            @if (auth()->user()->isCounselor())
                <div class="bg-[#FAF6EE] border border-[#E5D3AF] rounded-3xl p-6 space-y-4">
                    <h3 class="text-base font-bold text-[#2A1E1B]">Kelola Aduan</h3>

                    <form method="POST" action="{{ route('stories.assign', $story) }}" class="space-y-2">
                        @csrf @method('PATCH')
                        <label class="block text-xs font-semibold text-[#6F635B]">Tugaskan Konselor</label>
                        <select name="counselor_id" class="w-full px-3 py-2 rounded-xl bg-white border border-[#E5D3AF] text-xs">
                            @foreach ($counselors as $c)
                                <option value="{{ $c->id }}" @selected($story->counselor_id == $c->id)>{{ $c->user?->name }}</option>
                            @endforeach
                        </select>
                        <button type="submit" class="w-full py-2 rounded-xl bg-[#E5D3AF] text-xs font-semibold text-[#2A1E1B] cursor-pointer">Simpan Konselor</button>
                    </form>

                    <form method="POST" action="{{ route('stories.status', $story) }}" class="space-y-2 pt-3 border-t border-[#E5D3AF]">
                        @csrf @method('PATCH')
                        <label class="block text-xs font-semibold text-[#6F635B]">Ubah Status</label>
                        <select name="status" class="w-full px-3 py-2 rounded-xl bg-white border border-[#E5D3AF] text-xs">
                            @foreach (['pending', 'in_review', 'resolved', 'closed'] as $st)
                                <option value="{{ $st }}" @selected($story->status === $st)>{{ strtoupper(str_replace('_', ' ', $st)) }}</option>
                            @endforeach
                        </select>
                        <button type="submit" class="w-full py-2 rounded-xl bg-[#790D16] text-white text-xs font-semibold cursor-pointer">Perbarui Status</button>
                    </form>
                </div>

                <div class="bg-[#FAF6EE] border border-[#E5D3AF] rounded-3xl p-6 space-y-4">
                    <h3 class="text-base font-bold text-[#2A1E1B]">Tambah Tindak Lanjut</h3>
                    <form method="POST" action="{{ route('stories.follow-ups.store', $story) }}" class="space-y-3">
                        @csrf
                        @if (auth()->user()->isAdmin())
                            <select name="counselor_id" required class="w-full px-3 py-2 rounded-xl bg-white border border-[#E5D3AF] text-xs">
                                <option value="">Pilih Konselor</option>
                                @foreach ($counselors as $c)
                                    <option value="{{ $c->id }}">{{ $c->user?->name }}</option>
                                @endforeach
                            </select>
                        @endif
                        <input type="text" name="action_taken" required placeholder="Tindakan yang dilakukan"
                               class="w-full px-3 py-2 rounded-xl bg-white border border-[#E5D3AF] text-xs">
                        <textarea name="notes" rows="2" placeholder="Catatan tambahan (opsional)"
                                  class="w-full px-3 py-2 rounded-xl bg-white border border-[#E5D3AF] text-xs"></textarea>
                        <input type="datetime-local" name="follow_up_date" required
                               class="w-full px-3 py-2 rounded-xl bg-white border border-[#E5D3AF] text-xs">
                        <button type="submit" class="w-full py-2.5 rounded-xl bg-[#790D16] text-white text-xs font-semibold cursor-pointer">
                            Jadwalkan Tindak Lanjut
                        </button>
                    </form>
                </div>
            @endif

            {{-- Follow-Up History --}}
            <div class="bg-[#FAF6EE] border border-[#E5D3AF] rounded-3xl p-6 space-y-3">
                <h3 class="text-base font-bold text-[#2A1E1B]">Riwayat Tindak Lanjut</h3>
                @forelse ($story->followUps as $fu)
                    <div class="p-3.5 rounded-2xl bg-white border border-[#E5D3AF] space-y-1.5 text-xs">
                        <p class="font-semibold text-[#2A1E1B]">{{ $fu->action_taken }}</p>
                        <p class="text-[#6F635B]">{{ $fu->follow_up_date?->format('d M Y H:i') }}</p>
                        <div class="flex items-center justify-between pt-1">
                            <span class="px-2 py-0.5 rounded-full bg-[#AEC4D4]/50 font-semibold">{{ strtoupper($fu->status) }}</span>
                            @if ($fu->status === 'scheduled' && auth()->user()->isCounselor())
                                <form method="POST" action="{{ route('follow-ups.complete', $fu) }}">
                                    @csrf @method('PATCH')
                                    <button type="submit" class="font-semibold text-[#790D16] hover:underline cursor-pointer">Tandai Selesai</button>
                                </form>
                            @endif
                        </div>
                    </div>
                @empty
                    <p class="text-xs text-[#6F635B]">Belum ada tindak lanjut.</p>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
