<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\CraftProject;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class ProjectMaterialController extends Controller
{
    private const MAX_MATERIALS = 5;

    // GET /api/projects/{project}/materials
    public function index(
        Request $request,
        string $project
    ): JsonResponse {
        $craftProject = CraftProject::where(
            'user_id',
            $request->user()->id
        )->findOrFail($project);

        $materials = $craftProject->priorityMaterials()
            ->orderBy('id')
            ->get(['id', 'name']);

        return response()->json([
            'data' => $materials,
        ]);
    }

    // POST /api/projects/{project}/materials
    public function store(
        Request $request,
        string $project
    ): JsonResponse {
        return DB::transaction(function () use ($request, $project) {
            $craftProject = CraftProject::where(
                'user_id',
                $request->user()->id
            )->lockForUpdate()->findOrFail($project);

            $name = $request->input('name');

            if (is_string($name)) {
                $request->merge([
                    'name' => trim($name),
                ]);
            }

            $data = $request->validate([
                'name' => ['required', 'string', 'max:100'],
            ], [
                'name.required' => 'Nama bahan wajib diisi.',
                'name.string' => 'Nama bahan harus berupa teks.',
                'name.max' => 'Nama bahan maksimal 100 karakter.',
            ]);

            $duplicate = $craftProject->priorityMaterials()
                ->where('name', $data['name'])
                ->exists();

            if ($duplicate) {
                return response()->json([
                    'message' => 'Bahan sudah ada pada proyek ini.',
                ], 409);
            }

            $materialCount = $craftProject
                ->priorityMaterials()
                ->count();

            if ($materialCount >= self::MAX_MATERIALS) {
                throw ValidationException::withMessages([
                    'name' => [
                        'Maksimal 5 bahan prioritas per proyek.',
                    ],
                ]);
            }

            $material = $craftProject
                ->priorityMaterials()
                ->create([
                    'name' => $data['name'],
                ]);

            return response()->json([
                'data' => $material->only(['id', 'name']),
            ], 201);
        });
    }
}
