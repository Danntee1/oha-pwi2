@extends('layouts.admin')

@section('title', 'Input Quiz Q&A — Admin Panel Health Adventure')
@section('page_title', 'Input & Manajemen Quiz Q&A')
@section('page_subtitle', 'Tambah, ubah, dan aktifkan soal pilihan ganda AR yang langsung dikirim ke Unity via REST API')

@section('content')
<div class="grid lg:grid-cols-12 gap-6 items-start">
    <!-- Form Input Quiz Q&A Baru -->
    <div class="lg:col-span-5 bg-white rounded-2xl border-2 border-[#E5D5BE] p-6 shadow-sm space-y-4">
        <div>
            <h2 class="text-base font-extrabold text-[#6C3B1A]">Tambah Soal Quiz Q&amp;A Baru</h2>
            <p class="text-xs text-[#7B563A]">Otomatis muncul di API <code class="font-mono bg-[#FAF4E8] px-1 rounded">GET /api/quizzes</code> &amp; <code class="font-mono bg-[#FAF4E8] px-1 rounded">/api/quizzes/random</code></p>
        </div>

        <form method="POST" action="{{ route('admin.quizzes.store') }}" class="space-y-3">
            @csrf

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-bold text-[#6C3B1A] mb-1">Kategori *</label>
                    <select name="id_category" required class="w-full px-3 py-2 rounded-xl border border-[#C89B6E] text-sm bg-white">
                        <option value="">-- Pilih Kategori --</option>
                        @foreach ($categories as $cat)
                            <option value="{{ $cat->id_category }}" @selected(old('id_category') == $cat->id_category)>
                                {{ $cat->category_name }} ({{ $cat->marker_prefix ?: 'GEN' }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-bold text-[#6C3B1A] mb-1">Kode Marker AR *</label>
                    <input type="text" name="marker_code" required maxlength="30" value="{{ old('marker_code') }}"
                           placeholder="Contoh: AR-NUT-04"
                           class="w-full px-3 py-2 rounded-xl border border-[#C89B6E] text-sm font-mono uppercase">
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold text-[#6C3B1A] mb-1">Pertanyaan Quiz *</label>
                <textarea name="question" rows="3" required placeholder="Tulis pertanyaan edukasi kesehatan..."
                          class="w-full px-3 py-2 rounded-xl border border-[#C89B6E] text-sm">{{ old('question') }}</textarea>
            </div>

            <div class="grid sm:grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-bold text-[#6C3B1A] mb-1">Pilihan A *</label>
                    <input type="text" name="option_a" required maxlength="255" value="{{ old('option_a') }}"
                           class="w-full px-3 py-2 rounded-xl border border-[#C89B6E] text-sm">
                </div>
                <div>
                    <label class="block text-xs font-bold text-[#6C3B1A] mb-1">Pilihan B *</label>
                    <input type="text" name="option_b" required maxlength="255" value="{{ old('option_b') }}"
                           class="w-full px-3 py-2 rounded-xl border border-[#C89B6E] text-sm">
                </div>
                <div>
                    <label class="block text-xs font-bold text-[#6C3B1A] mb-1">Pilihan C *</label>
                    <input type="text" name="option_c" required maxlength="255" value="{{ old('option_c') }}"
                           class="w-full px-3 py-2 rounded-xl border border-[#C89B6E] text-sm">
                </div>
                <div>
                    <label class="block text-xs font-bold text-[#6C3B1A] mb-1">Pilihan D *</label>
                    <input type="text" name="option_d" required maxlength="255" value="{{ old('option_d') }}"
                           class="w-full px-3 py-2 rounded-xl border border-[#C89B6E] text-sm">
                </div>
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-bold text-[#6C3B1A] mb-1">Jawaban Benar *</label>
                    <select name="correct_answer" required class="w-full px-3 py-2 rounded-xl border border-[#C89B6E] text-sm bg-white font-bold">
                        @foreach (['A', 'B', 'C', 'D'] as $opt)
                            <option value="{{ $opt }}" @selected(old('correct_answer', 'A') === $opt)>Pilihan {{ $opt }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold text-[#6C3B1A] mb-1">Poin *</label>
                    <input type="number" name="points" required min="1" max="10000" value="{{ old('points', 100) }}"
                           class="w-full px-3 py-2 rounded-xl border border-[#C89B6E] text-sm">
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold text-[#6C3B1A] mb-1">Pembahasan / Penjelasan Jawaban</label>
                <textarea name="explanation" rows="2" placeholder="Ditampilkan setelah pemain menjawab di Unity..."
                          class="w-full px-3 py-2 rounded-xl border border-[#C89B6E] text-sm">{{ old('explanation') }}</textarea>
            </div>

            <label class="inline-flex items-center gap-2 text-xs font-bold text-[#6C3B1A] cursor-pointer">
                <input type="checkbox" name="is_active" value="1" checked class="rounded border-[#9F754A] text-[#9ABF17]">
                <span>Aktifkan soal untuk dimainkan di game AR Unity</span>
            </label>

            <button type="submit"
                    class="w-full py-3 rounded-xl bg-[#9ABF17] text-[#FFF8E2] font-extrabold text-sm shadow-[0_4px_0_#587738] hover:brightness-105">
                + Simpan Soal Quiz Q&amp;A
            </button>
        </form>
    </div>

    <!-- Daftar & Filter Soal Quiz Q&A -->
    <div class="lg:col-span-7 space-y-4">
        <form method="GET" action="{{ route('admin.quizzes.index') }}"
              class="bg-white rounded-2xl border-2 border-[#E5D5BE] p-4 shadow-sm flex flex-col sm:flex-row items-stretch sm:items-center gap-2.5 sm:gap-3">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari pertanyaan atau marker..."
                   class="flex-1 min-w-0 px-3 py-2 rounded-xl border border-[#C89B6E] text-sm">
            <select name="id_category" class="px-3 py-2 rounded-xl border border-[#C89B6E] text-sm bg-white">
                <option value="">Semua Kategori</option>
                @foreach ($categories as $cat)
                    <option value="{{ $cat->id_category }}" @selected((string) request('id_category') === (string) $cat->id_category)>
                        {{ $cat->category_name }}
                    </option>
                @endforeach
            </select>
            <button type="submit" class="px-4 py-2 rounded-xl bg-[#62CAE7] text-[#185A6C] font-extrabold text-xs shadow-[0_3px_0_#185A6C]">
                Filter
            </button>
            @if (request()->filled('search') || request()->filled('id_category'))
                <a href="{{ route('admin.quizzes.index') }}" class="px-3 py-2 rounded-xl bg-[#FAF4E8] text-xs font-bold text-[#6C3B1A] text-center">
                    Reset
                </a>
            @endif
        </form>

        <div class="space-y-3">
            @forelse ($quizzes as $quiz)
                <div class="bg-white rounded-2xl border-2 border-[#E5D5BE] p-5 shadow-sm space-y-3">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="px-2.5 py-0.5 rounded-lg bg-[#6C3B1A] text-[#FFF8E2] font-mono text-xs font-bold">
                                {{ $quiz->marker_code }}
                            </span>
                            <span class="px-2.5 py-0.5 rounded-lg bg-[#F4D8B8] text-[#6C3B1A] text-xs font-bold">
                                {{ $quiz->category?->category_name ?? '-' }}
                            </span>
                            <span class="px-2.5 py-0.5 rounded-lg bg-[#9ABF17]/20 text-[#587738] text-xs font-extrabold">
                                +{{ $quiz->points }} Poin
                            </span>
                        </div>

                        <div class="flex items-center gap-1.5">
                            <form method="POST" action="{{ route('admin.quizzes.toggle', $quiz->id_quiz) }}">
                                @csrf
                                @method('PATCH')
                                <button type="submit"
                                        class="px-2.5 py-1 rounded-lg text-xs font-bold {{ $quiz->is_active ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-200 text-slate-700' }}">
                                    {{ $quiz->is_active ? '● Aktif' : '○ Nonaktif' }}
                                </button>
                            </form>

                            <button type="button"
                                    onclick="openQuizEdit({{ json_encode([
                                        'id' => $quiz->id_quiz,
                                        'id_category' => $quiz->id_category,
                                        'marker_code' => $quiz->marker_code,
                                        'question' => $quiz->question,
                                        'option_a' => $quiz->option_a,
                                        'option_b' => $quiz->option_b,
                                        'option_c' => $quiz->option_c,
                                        'option_d' => $quiz->option_d,
                                        'correct_answer' => $quiz->correct_answer,
                                        'points' => $quiz->points,
                                        'explanation' => $quiz->explanation ?? '',
                                        'is_active' => (bool) $quiz->is_active,
                                    ]) }})"
                                    class="px-2.5 py-1 rounded-lg bg-[#62CAE7]/25 text-[#185A6C] text-xs font-bold hover:bg-[#62CAE7]/40">
                                Edit
                            </button>

                            <form method="POST" action="{{ route('admin.quizzes.destroy', $quiz->id_quiz) }}"
                                  onsubmit="return confirm('Hapus soal {{ $quiz->marker_code }}?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="px-2.5 py-1 rounded-lg bg-red-100 text-red-700 text-xs font-bold hover:bg-red-200">
                                    Hapus
                                </button>
                            </form>
                        </div>
                    </div>

                    <p class="font-bold text-sm text-[#3E2210]">{{ $quiz->question }}</p>

                    <div class="grid sm:grid-cols-2 gap-2 text-xs">
                        @foreach (['A' => $quiz->option_a, 'B' => $quiz->option_b, 'C' => $quiz->option_c, 'D' => $quiz->option_d] as $letter => $text)
                            <div class="px-3 py-2 rounded-xl border {{ $quiz->correct_answer === $letter ? 'bg-emerald-50 border-emerald-400 font-bold text-emerald-900' : 'bg-[#FAF4E8] border-[#E5D5BE] text-[#5B3318]' }}">
                                <span class="font-extrabold mr-1">{{ $letter }}.</span> {{ $text }}
                                @if ($quiz->correct_answer === $letter)
                                    <span class="ml-1 text-[10px] uppercase text-emerald-700">(Benar)</span>
                                @endif
                            </div>
                        @endforeach
                    </div>

                    @if ($quiz->explanation)
                        <p class="text-xs text-[#7B563A] bg-[#FFF8E2] rounded-xl px-3 py-2 border border-[#E5D5BE]">
                            <strong>Pembahasan:</strong> {{ $quiz->explanation }}
                        </p>
                    @endif
                </div>
            @empty
                <div class="bg-white rounded-2xl border-2 border-[#E5D5BE] p-8 text-center text-sm text-[#7B563A]">
                    Belum ada soal quiz yang cocok dengan filter Anda.
                </div>
            @endforelse
        </div>

        <div>
            {{ $quizzes->links() }}
        </div>
    </div>
</div>

<!-- Modal Edit Quiz -->
<div id="modalEditQuiz" class="hidden fixed inset-0 z-50 bg-black/50 flex items-center justify-center p-4 overflow-y-auto">
    <div class="bg-white rounded-2xl border-4 border-[#9F754A] max-w-xl w-full max-h-[90vh] overflow-y-auto p-5 sm:p-6 space-y-4 shadow-xl my-4">
        <div class="flex items-center justify-between">
            <h3 class="text-lg font-extrabold text-[#6C3B1A]">Edit Soal Quiz Q&amp;A</h3>
            <button type="button" onclick="document.getElementById('modalEditQuiz').classList.add('hidden')" class="text-sm font-bold text-[#7B563A]">✕</button>
        </div>
        <form id="formEditQuiz" method="POST" class="space-y-3">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-bold text-[#6C3B1A] mb-1">Kategori *</label>
                    <select id="editQuizCategory" name="id_category" required class="w-full px-3 py-2 rounded-xl border border-[#C89B6E] text-sm bg-white">
                        @foreach ($categories as $cat)
                            <option value="{{ $cat->id_category }}">{{ $cat->category_name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold text-[#6C3B1A] mb-1">Kode Marker AR *</label>
                    <input id="editQuizMarker" type="text" name="marker_code" required maxlength="30"
                           class="w-full px-3 py-2 rounded-xl border border-[#C89B6E] text-sm font-mono uppercase">
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold text-[#6C3B1A] mb-1">Pertanyaan *</label>
                <textarea id="editQuizQuestion" name="question" rows="3" required
                          class="w-full px-3 py-2 rounded-xl border border-[#C89B6E] text-sm"></textarea>
            </div>

            <div class="grid sm:grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-bold text-[#6C3B1A] mb-1">Pilihan A *</label>
                    <input id="editQuizOptA" type="text" name="option_a" required maxlength="255" class="w-full px-3 py-2 rounded-xl border border-[#C89B6E] text-sm">
                </div>
                <div>
                    <label class="block text-xs font-bold text-[#6C3B1A] mb-1">Pilihan B *</label>
                    <input id="editQuizOptB" type="text" name="option_b" required maxlength="255" class="w-full px-3 py-2 rounded-xl border border-[#C89B6E] text-sm">
                </div>
                <div>
                    <label class="block text-xs font-bold text-[#6C3B1A] mb-1">Pilihan C *</label>
                    <input id="editQuizOptC" type="text" name="option_c" required maxlength="255" class="w-full px-3 py-2 rounded-xl border border-[#C89B6E] text-sm">
                </div>
                <div>
                    <label class="block text-xs font-bold text-[#6C3B1A] mb-1">Pilihan D *</label>
                    <input id="editQuizOptD" type="text" name="option_d" required maxlength="255" class="w-full px-3 py-2 rounded-xl border border-[#C89B6E] text-sm">
                </div>
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-bold text-[#6C3B1A] mb-1">Jawaban Benar *</label>
                    <select id="editQuizAnswer" name="correct_answer" required class="w-full px-3 py-2 rounded-xl border border-[#C89B6E] text-sm bg-white font-bold">
                        <option value="A">Pilihan A</option>
                        <option value="B">Pilihan B</option>
                        <option value="C">Pilihan C</option>
                        <option value="D">Pilihan D</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold text-[#6C3B1A] mb-1">Poin *</label>
                    <input id="editQuizPoints" type="number" name="points" required min="1" max="10000"
                           class="w-full px-3 py-2 rounded-xl border border-[#C89B6E] text-sm">
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold text-[#6C3B1A] mb-1">Pembahasan</label>
                <textarea id="editQuizExplanation" name="explanation" rows="2"
                          class="w-full px-3 py-2 rounded-xl border border-[#C89B6E] text-sm"></textarea>
            </div>

            <label class="inline-flex items-center gap-2 text-xs font-bold text-[#6C3B1A] cursor-pointer">
                <input id="editQuizActive" type="checkbox" name="is_active" value="1" class="rounded border-[#9F754A] text-[#9ABF17]">
                <span>Soal aktif di API Unity</span>
            </label>

            <div class="flex justify-end gap-2 pt-2">
                <button type="button" onclick="document.getElementById('modalEditQuiz').classList.add('hidden')"
                        class="px-4 py-2 rounded-xl border border-[#C89B6E] text-xs font-bold text-[#6C3B1A]">Batal</button>
                <button type="submit"
                        class="px-4 py-2 rounded-xl bg-[#9ABF17] text-[#FFF8E2] text-xs font-extrabold shadow-[0_3px_0_#587738]">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>

<script>
    function openQuizEdit(quiz) {
        document.getElementById('formEditQuiz').action = "{{ url('/admin/quizzes') }}/" + quiz.id;
        document.getElementById('editQuizCategory').value = quiz.id_category;
        document.getElementById('editQuizMarker').value = quiz.marker_code;
        document.getElementById('editQuizQuestion').value = quiz.question;
        document.getElementById('editQuizOptA').value = quiz.option_a;
        document.getElementById('editQuizOptB').value = quiz.option_b;
        document.getElementById('editQuizOptC').value = quiz.option_c;
        document.getElementById('editQuizOptD').value = quiz.option_d;
        document.getElementById('editQuizAnswer').value = quiz.correct_answer;
        document.getElementById('editQuizPoints').value = quiz.points;
        document.getElementById('editQuizExplanation').value = quiz.explanation || '';
        document.getElementById('editQuizActive').checked = !!quiz.is_active;
        document.getElementById('modalEditQuiz').classList.remove('hidden');
    }
</script>
@endsection
