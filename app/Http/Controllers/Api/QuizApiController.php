<?php

namespace App\Http\Controllers\Api;

use App\Http\Resources\QuizResource;
use App\Models\Quiz;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class QuizApiController extends BaseApiController
{
    /**
     * GET /api/quizzes
     */
    public function index(Request $request): JsonResponse
    {
        $query = Quiz::with('category')->orderBy('id_quiz', 'desc');

        if ($request->filled('id_category')) {
            $query->where('id_category', $request->integer('id_category'));
        }

        if ($request->filled('marker_code')) {
            $query->where('marker_code', $request->string('marker_code')->toString());
        }

        if ($request->has('is_active')) {
            $query->where('is_active', $request->boolean('is_active'));
        }

        if ($request->filled('search')) {
            $term = '%' . $request->string('search')->toString() . '%';
            $query->where(function ($q) use ($term) {
                $q->where('question', 'like', $term)
                  ->orWhere('marker_code', 'like', $term);
            });
        }

        $quizzes = $query->get();

        return $this->successResponse(
            QuizResource::collection($quizzes),
            'Daftar soal quiz berhasil diambil',
            200,
            ['total_data' => $quizzes->count()]
        );
    }

    /**
     * POST /api/quizzes
     */
    public function store(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'id_category' => 'required|integer|exists:quiz_categories,id_category',
            'marker_code' => 'required|string|min:2|max:30|unique:quizzes,marker_code',
            'question' => 'required|string|min:5',
            'option_a' => 'required|string|max:255',
            'option_b' => 'required|string|max:255',
            'option_c' => 'required|string|max:255',
            'option_d' => 'required|string|max:255',
            'correct_answer' => 'required|in:A,B,C,D,a,b,c,d',
            'points' => 'required|integer|min:1|max:10000',
            'explanation' => 'nullable|string',
            'is_active' => 'sometimes|boolean',
        ]);

        if ($validator->fails()) {
            return $this->validationFailedResponse(
                'Validasi data quiz gagal',
                $validator->errors()
            );
        }

        $data = $validator->validated();
        $data['correct_answer'] = strtoupper($data['correct_answer']);
        $data['marker_code'] = strtoupper(trim($data['marker_code']));
        $data['is_active'] = $data['is_active'] ?? true;

        $quiz = Quiz::create($data);
        $quiz->load('category');

        return $this->successResponse(
            new QuizResource($quiz),
            'Soal quiz berhasil ditambahkan',
            201
        );
    }

    /**
     * GET /api/quizzes/{id}
     */
    public function show($id): JsonResponse
    {
        $quiz = Quiz::with('category')->find($id);

        if (!$quiz) {
            return $this->notFoundResponse('Data quiz', $id);
        }

        return $this->successResponse(
            new QuizResource($quiz),
            'Detail soal quiz berhasil diambil'
        );
    }

    /**
     * PUT / PATCH /api/quizzes/{id}
     */
    public function update(Request $request, $id): JsonResponse
    {
        $quiz = Quiz::find($id);

        if (!$quiz) {
            return $this->notFoundResponse('Data quiz', $id);
        }

        $validator = Validator::make($request->all(), [
            'id_category' => 'sometimes|required|integer|exists:quiz_categories,id_category',
            'marker_code' => 'sometimes|required|string|min:2|max:30|unique:quizzes,marker_code,' . $id . ',id_quiz',
            'question' => 'sometimes|required|string|min:5',
            'option_a' => 'sometimes|required|string|max:255',
            'option_b' => 'sometimes|required|string|max:255',
            'option_c' => 'sometimes|required|string|max:255',
            'option_d' => 'sometimes|required|string|max:255',
            'correct_answer' => 'sometimes|required|in:A,B,C,D,a,b,c,d',
            'points' => 'sometimes|required|integer|min:1|max:10000',
            'explanation' => 'sometimes|nullable|string',
            'is_active' => 'sometimes|boolean',
        ]);

        if ($validator->fails()) {
            return $this->validationFailedResponse(
                'Validasi perubahan data quiz gagal',
                $validator->errors()
            );
        }

        $data = $validator->validated();
        if (isset($data['correct_answer'])) {
            $data['correct_answer'] = strtoupper($data['correct_answer']);
        }
        if (isset($data['marker_code'])) {
            $data['marker_code'] = strtoupper(trim($data['marker_code']));
        }

        $quiz->update($data);
        $quiz->load('category');

        return $this->successResponse(
            new QuizResource($quiz),
            'Soal quiz berhasil diperbarui'
        );
    }

    /**
     * DELETE /api/quizzes/{id}
     */
    public function destroy($id): JsonResponse
    {
        $quiz = Quiz::find($id);

        if (!$quiz) {
            return $this->notFoundResponse('Data quiz', $id);
        }

        $kode = $quiz->marker_code;
        $quiz->delete();

        return $this->successResponse(
            null,
            'Soal quiz "' . $kode . '" berhasil dihapus'
        );
    }

    /**
     * GET /api/quizzes/random
     * Endpoint khusus Unity untuk mengambil 1 soal aktif (atau berdasarkan marker_code / id_category).
     */
    public function random(Request $request): JsonResponse
    {
        $query = Quiz::with('category')->where('is_active', true);

        if ($request->filled('marker_code')) {
            $query->where('marker_code', strtoupper(trim($request->string('marker_code')->toString())));
        }

        if ($request->filled('id_category')) {
            $query->where('id_category', $request->integer('id_category'));
        }

        $quiz = $query->inRandomOrder()->first();

        if (!$quiz) {
            return response()->json([
                'success' => false,
                'message' => 'Tidak ada soal quiz aktif yang tersedia untuk kriteria tersebut',
                'data' => null,
            ], 404);
        }

        return $this->successResponse(
            new QuizResource($quiz),
            'Soal quiz acak berhasil diambil untuk Unity AR'
        );
    }

    /**
     * POST /api/quizzes/{id}/check-answer
     * Endpoint khusus Unity untuk memvalidasi jawaban pemain dan menghitung poin.
     */
    public function checkAnswer(Request $request, $id): JsonResponse
    {
        $quiz = Quiz::find($id);

        if (!$quiz) {
            return $this->notFoundResponse('Data quiz', $id);
        }

        $validator = Validator::make($request->all(), [
            'answer' => 'required|in:A,B,C,D,a,b,c,d',
        ]);

        if ($validator->fails()) {
            return $this->validationFailedResponse(
                'Validasi jawaban quiz gagal',
                $validator->errors()
            );
        }

        $submitted = strtoupper($validator->validated()['answer']);
        $isCorrect = $submitted === strtoupper($quiz->correct_answer);

        return $this->successResponse([
            'id_quiz' => $quiz->id_quiz,
            'kode_marker' => $quiz->marker_code,
            'jawaban_dikirim' => $submitted,
            'jawaban_benar' => $quiz->correct_answer,
            'benar' => $isCorrect,
            'poin_diperoleh' => $isCorrect ? $quiz->points : 0,
            'pembahasan' => $quiz->explanation,
        ], $isCorrect ? 'Jawaban benar!' : 'Jawaban belum tepat');
    }
}
