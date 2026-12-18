<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Quiz;
use App\Models\QuizCategory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminQuizController extends Controller
{
    /**
     * Halaman Input & Manajemen Quiz Q&A.
     */
    public function index(Request $request): View
    {
        $categories = QuizCategory::orderBy('id_category')->get();

        $query = Quiz::with('category')->orderByDesc('id_quiz');

        if ($request->filled('id_category')) {
            $query->where('id_category', $request->integer('id_category'));
        }

        if ($request->filled('search')) {
            $term = '%' . trim((string) $request->query('search')) . '%';
            $query->where(function ($q) use ($term) {
                $q->where('question', 'like', $term)
                    ->orWhere('marker_code', 'like', $term);
            });
        }

        $quizzes = $query->paginate(10)->withQueryString();

        return view('admin.quizzes.index', compact('quizzes', 'categories'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'id_category' => 'required|integer|exists:quiz_categories,id_category',
            'marker_code' => 'required|string|min:2|max:30|unique:quizzes,marker_code',
            'question' => 'required|string|min:5',
            'option_a' => 'required|string|max:255',
            'option_b' => 'required|string|max:255',
            'option_c' => 'required|string|max:255',
            'option_d' => 'required|string|max:255',
            'correct_answer' => 'required|in:A,B,C,D',
            'points' => 'required|integer|min:1|max:10000',
            'explanation' => 'nullable|string',
            'is_active' => 'nullable|boolean',
        ]);

        $validated['marker_code'] = strtoupper(trim($validated['marker_code']));
        $validated['is_active'] = $request->boolean('is_active', true);

        Quiz::create($validated);

        return redirect()
            ->route('admin.quizzes.index')
            ->with('success', 'Soal Quiz Q&A berhasil ditambahkan dan langsung tersedia di API Unity.');
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $quiz = Quiz::findOrFail($id);

        $validated = $request->validate([
            'id_category' => 'required|integer|exists:quiz_categories,id_category',
            'marker_code' => 'required|string|min:2|max:30|unique:quizzes,marker_code,' . $id . ',id_quiz',
            'question' => 'required|string|min:5',
            'option_a' => 'required|string|max:255',
            'option_b' => 'required|string|max:255',
            'option_c' => 'required|string|max:255',
            'option_d' => 'required|string|max:255',
            'correct_answer' => 'required|in:A,B,C,D',
            'points' => 'required|integer|min:1|max:10000',
            'explanation' => 'nullable|string',
            'is_active' => 'nullable|boolean',
        ]);

        $validated['marker_code'] = strtoupper(trim($validated['marker_code']));
        $validated['is_active'] = $request->boolean('is_active');

        $quiz->update($validated);

        return redirect()
            ->route('admin.quizzes.index')
            ->with('success', 'Soal Quiz Q&A berhasil diperbarui.');
    }

    public function toggleStatus(int $id): RedirectResponse
    {
        $quiz = Quiz::findOrFail($id);
        $quiz->update(['is_active' => !$quiz->is_active]);

        return redirect()
            ->route('admin.quizzes.index')
            ->with('success', 'Status soal "' . $quiz->marker_code . '" diubah menjadi ' . ($quiz->is_active ? 'Aktif' : 'Nonaktif') . '.');
    }

    public function destroy(int $id): RedirectResponse
    {
        $quiz = Quiz::findOrFail($id);
        $kode = $quiz->marker_code;
        $quiz->delete();

        return redirect()
            ->route('admin.quizzes.index')
            ->with('success', 'Soal Quiz "' . $kode . '" berhasil dihapus.');
    }
}
