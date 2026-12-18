<?php

namespace App\Http\Controllers\Api;

use App\Http\Resources\QuizCategoryResource;
use App\Models\Quiz;
use App\Models\QuizCategory;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class QuizCategoryApiController extends BaseApiController
{
    /**
     * GET /api/quiz-categories
     */
    public function index(): JsonResponse
    {
        $categories = QuizCategory::withCount('quizzes')
            ->orderBy('id_category', 'asc')
            ->get();

        return $this->successResponse(
            QuizCategoryResource::collection($categories),
            'Daftar kategori quiz berhasil diambil',
            200,
            ['total_data' => $categories->count()]
        );
    }

    /**
     * POST /api/quiz-categories
     */
    public function store(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'category_name' => 'required|string|min:3|max:50|unique:quiz_categories,category_name',
            'marker_prefix' => 'nullable|string|max:20',
            'description' => 'required|string',
        ]);

        if ($validator->fails()) {
            return $this->validationFailedResponse(
                'Validasi kategori quiz gagal',
                $validator->errors()
            );
        }

        $category = QuizCategory::create($validator->validated());
        $category->loadCount('quizzes');

        return $this->successResponse(
            new QuizCategoryResource($category),
            'Kategori quiz berhasil ditambahkan',
            201
        );
    }

    /**
     * GET /api/quiz-categories/{id}
     */
    public function show($id): JsonResponse
    {
        $category = QuizCategory::withCount('quizzes')->find($id);

        if (!$category) {
            return $this->notFoundResponse('Data kategori quiz', $id);
        }

        return $this->successResponse(
            new QuizCategoryResource($category),
            'Detail kategori quiz berhasil diambil'
        );
    }

    /**
     * PUT / PATCH /api/quiz-categories/{id}
     */
    public function update(Request $request, $id): JsonResponse
    {
        $category = QuizCategory::find($id);

        if (!$category) {
            return $this->notFoundResponse('Data kategori quiz', $id);
        }

        $validator = Validator::make($request->all(), [
            'category_name' => 'sometimes|required|string|min:3|max:50|unique:quiz_categories,category_name,' . $id . ',id_category',
            'marker_prefix' => 'sometimes|nullable|string|max:20',
            'description' => 'sometimes|required|string',
        ]);

        if ($validator->fails()) {
            return $this->validationFailedResponse(
                'Validasi perubahan kategori quiz gagal',
                $validator->errors()
            );
        }

        $category->update($validator->validated());
        $category->loadCount('quizzes');

        return $this->successResponse(
            new QuizCategoryResource($category),
            'Kategori quiz berhasil diperbarui'
        );
    }

    /**
     * DELETE /api/quiz-categories/{id}
     */
    public function destroy($id): JsonResponse
    {
        $category = QuizCategory::find($id);

        if (!$category) {
            return $this->notFoundResponse('Data kategori quiz', $id);
        }

        // Cegah penghapusan jika kategori masih digunakan oleh soal quiz (Proteksi Relasi Foreign Key)
        if (Quiz::where('id_category', $id)->exists()) {
            return $this->validationFailedResponse(
                'Kategori "' . $category->category_name . '" tidak dapat dihapus karena masih digunakan oleh soal quiz'
            );
        }

        $namaKategori = $category->category_name;
        $category->delete();

        return $this->successResponse(
            null,
            'Kategori "' . $namaKategori . '" berhasil dihapus'
        );
    }
}
