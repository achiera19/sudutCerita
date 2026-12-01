@extends('layouts.app')

@section('title', 'Tulis Cerita — SudutCerita')
@section('breadcrumb', 'Cerita Saya / Tulis Baru')

@section('content')
<div class="max-w-3xl">
    <div class="mb-6">
        <a href="{{ route('stories.index') }}" class="text-xs font-semibold text-[#6F635B] hover:text-[#790D16]">← Kembali ke Daftar Cerita</a>
        <h1 class="text-2xl font-bold text-[#2A1E1B] mt-2">Tulis Cerita atau Aduan</h1>
        <p class="text-sm text-[#6F635B]">Ceritamu akan dijaga kerahasiaannya oleh Guru BK.</p>
    </div>

    <form method="POST" action="{{ route('stories.store') }}" enctype="multipart/form-data"
          class="bg-[#FAF6EE] border border-[#E5D3AF] rounded-3xl p-6 sm:p-8 space-y-5">
        @csrf

        <div>
            <label for="title" class="block text-sm font-semibold text-[#2A1E1B] mb-1.5">Judul Cerita</label>
            <input id="title" name="title" type="text" value="{{ old('title') }}" required maxlength="150"
                   placeholder="Ringkasan singkat hal yang ingin kamu ceritakan"
                   class="w-full px-4 py-2.5 rounded-xl bg-white border border-[#E5D3AF] text-sm focus:outline-none focus:ring-2 focus:ring-[#790D16]">
        </div>

        <div class="grid sm:grid-cols-2 gap-4">
            <div>
                <label for="category_id" class="block text-sm font-semibold text-[#2A1E1B] mb-1.5">Kategori</label>
                <select id="category_id" name="category_id" class="w-full px-4 py-2.5 rounded-xl bg-white border border-[#E5D3AF] text-sm">
                    <option value="">Pilih Kategori</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" @selected(old('category_id') == $category->id)>
                            {{ $category->name }} ({{ ucfirst($category->urgency_level) }})
                        </option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="counselor_id" class="block text-sm font-semibold text-[#2A1E1B] mb-1.5">Pilih Konselor (Opsional)</label>
                <select id="counselor_id" name="counselor_id" class="w-full px-4 py-2.5 rounded-xl bg-white border border-[#E5D3AF] text-sm">
                    <option value="">Ditugaskan Otomatis / Mana Saja</option>
                    @foreach ($counselors as $counselor)
                        <option value="{{ $counselor->id }}" @selected(old('counselor_id') == $counselor->id)>
                            {{ $counselor->user?->name }}
                        </option>
                    @endforeach
                </select>
            </div>
        </div>

        <div>
            <label for="content" class="block text-sm font-semibold text-[#2A1E1B] mb-1.5">Isi Cerita</label>
            <textarea id="content" name="content" rows="6" required
                      placeholder="Tuliskan ceritamu di sini dengan tenang..."
                      class="w-full px-4 py-3 rounded-xl bg-white border border-[#E5D3AF] text-sm focus:outline-none focus:ring-2 focus:ring-[#790D16]">{{ old('content') }}</textarea>
        </div>

        <div>
            <label for="attachments" class="block text-sm font-semibold text-[#2A1E1B] mb-1.5">Lampiran Pendukung (Opsional, maks. 5 file)</label>
            <input id="attachments" name="attachments[]" type="file" multiple
                   class="w-full text-xs text-[#6F635B] file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-[#E5D3AF] file:text-[#2A1E1B]">
        </div>

        <label class="flex items-center gap-2.5 text-sm text-[#2A1E1B] cursor-pointer">
            <input type="checkbox" name="is_anonymous" value="1" @checked(old('is_anonymous')) class="rounded border-[#E5D3AF] text-[#790D16]">
            <span>Kirim secara anonim (sembunyikan nama saya dari daftar umum)</span>
        </label>

        <button type="submit" class="px-6 py-3 rounded-xl bg-[#790D16] hover:bg-[#5E0A11] text-white text-sm font-semibold cursor-pointer">
            Kirim Cerita
        </button>
    </form>
</div>
@endsection
