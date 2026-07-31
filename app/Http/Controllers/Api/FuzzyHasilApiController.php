<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\FuzzyHasilRequest;
use App\Http\Resources\FuzzyHasilResource;
use App\Models\FuzzyHasil;

class FuzzyHasilApiController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return FuzzyHasilResource::collection(FuzzyHasil::all());
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(FuzzyHasilRequest $request)
    {
        $fuzzy = FuzzyHasil::create($request->validated());

        return response()->json([
            'message' => 'Data fuzzy berhasil ditambahkan.',
            'data' => new FuzzyHasilResource($fuzzy),
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(FuzzyHasil $fuzzyHasil)
    {
        return new FuzzyHasilResource($fuzzyHasil);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(FuzzyHasilRequest $request, FuzzyHasil $fuzzyHasil)
    {
        $fuzzyHasil->update($request->validated());

        return response()->json([
            'message' => 'Data fuzzy berhasil diupdate.',
            'data' => new FuzzyHasilResource($fuzzyHasil),
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(FuzzyHasil $fuzzyHasil)
    {
        $fuzzyHasil->delete();

        return response()->json([
            'message' => 'Data fuzzy berhasil dihapus.',
        ]);
    }
}