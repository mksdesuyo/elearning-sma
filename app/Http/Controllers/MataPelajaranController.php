<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreMataPelajaranRequest;
use App\Http\Requests\UpdateMataPelajaranRequest;
use App\Models\MataPelajaran;
use Illuminate\Http\JsonResponse;

class MataPelajaranController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): JsonResponse
    {
        $subjects = MataPelajaran::all();

        return response()->json([
            'success' => true,
            'data' => $subjects,
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreMataPelajaranRequest $request): JsonResponse
    {
        $subject = MataPelajaran::create($request->validated());

        return response()->json([
            'success' => true,
            'message' => 'Mata Pelajaran created successfully.',
            'data' => $subject,
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(MataPelajaran $mataPelajaran): JsonResponse
    {
        return response()->json([
            'success' => true,
            'data' => $mataPelajaran,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateMataPelajaranRequest $request, MataPelajaran $mataPelajaran): JsonResponse
    {
        $mataPelajaran->update($request->validated());

        return response()->json([
            'success' => true,
            'message' => 'Mata Pelajaran updated successfully.',
            'data' => $mataPelajaran,
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(MataPelajaran $mataPelajaran): JsonResponse
    {
        $mataPelajaran->delete();

        return response()->json([
            'success' => true,
            'message' => 'Mata Pelajaran deleted successfully.',
        ]);
    }
}
