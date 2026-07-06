<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTugasRequest;
use App\Http\Requests\UpdateTugasRequest;
use App\Models\Tugas;
use Illuminate\Http\JsonResponse;

class TugasController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): JsonResponse
    {
        $tasks = Tugas::all();

        return response()->json([
            'success' => true,
            'data' => $tasks,
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreTugasRequest $request): JsonResponse
    {
        $data = $request->validated();
        $filePath = null;

        // If type is 'tugas_file', handle local storage file uploads securely
        if ($data['type'] === 'tugas_file' && $request->hasFile('file')) {
            $filePath = $request->file('file')->store('tugas', 'local');
            // File is securely uploaded and stored on the local disk.
        }

        $tugas = Tugas::create($data);

        return response()->json([
            'success' => true,
            'message' => 'Tugas created successfully.',
            'data' => $tugas,
            'uploaded_file_path' => $filePath,
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Tugas $tugas): JsonResponse
    {
        return response()->json([
            'success' => true,
            'data' => $tugas,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateTugasRequest $request, Tugas $tugas): JsonResponse
    {
        $data = $request->validated();
        $filePath = null;

        // If type is 'tugas_file', handle local storage file uploads securely
        if ($data['type'] === 'tugas_file' && $request->hasFile('file')) {
            $filePath = $request->file('file')->store('tugas', 'local');
        }

        $tugas->update($data);

        return response()->json([
            'success' => true,
            'message' => 'Tugas updated successfully.',
            'data' => $tugas,
            'uploaded_file_path' => $filePath,
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Tugas $tugas): JsonResponse
    {
        $tugas->delete();

        return response()->json([
            'success' => true,
            'message' => 'Tugas deleted successfully.',
        ]);
    }
}
