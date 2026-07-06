<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreMateriRequest;
use App\Http\Requests\UpdateMateriRequest;
use App\Models\Materi;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;

class MateriController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): JsonResponse
    {
        Gate::authorize('viewAny', Materi::class);

        $materials = Materi::all();

        return response()->json([
            'success' => true,
            'data' => $materials,
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreMateriRequest $request): JsonResponse
    {
        Gate::authorize('create', Materi::class);

        $data = $request->validated();

        if ($request->hasFile('file')) {
            // Securely store file locally under 'materi' folder
            $path = $request->file('file')->store('materi', 'local');
            $data['file_path'] = $path;
        }

        $materi = Materi::create($data);

        return response()->json([
            'success' => true,
            'message' => 'Materi created successfully.',
            'data' => $materi,
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Materi $materi): JsonResponse
    {
        Gate::authorize('view', $materi);

        return response()->json([
            'success' => true,
            'data' => $materi,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateMateriRequest $request, Materi $materi): JsonResponse
    {
        Gate::authorize('update', $materi);

        $data = $request->validated();

        if ($request->hasFile('file')) {
            // Delete old file if it exists
            if ($materi->file_path && Storage::disk('local')->exists($materi->file_path)) {
                Storage::disk('local')->delete($materi->file_path);
            }

            // Securely store new file locally
            $path = $request->file('file')->store('materi', 'local');
            $data['file_path'] = $path;
        }

        $materi->update($data);

        return response()->json([
            'success' => true,
            'message' => 'Materi updated successfully.',
            'data' => $materi,
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Materi $materi): JsonResponse
    {
        Gate::authorize('delete', $materi);

        // Delete associated file
        if ($materi->file_path && Storage::disk('local')->exists($materi->file_path)) {
            Storage::disk('local')->delete($materi->file_path);
        }

        $materi->delete();

        return response()->json([
            'success' => true,
            'message' => 'Materi deleted successfully.',
        ]);
    }
}
