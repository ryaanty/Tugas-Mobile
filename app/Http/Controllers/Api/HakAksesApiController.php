<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\HakAksesRequest;
use App\Http\Resources\HakAksesResource;
use App\Models\HakAkses;

class HakAksesApiController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return HakAksesResource::collection(HakAkses::all());
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(HakAksesRequest $request)
    {
        $hakAkses = HakAkses::create($request->validated());

        return response()->json([
            'message' => 'Data hak akses berhasil ditambahkan.',
            'data' => new HakAksesResource($hakAkses),
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(HakAkses $hakAkses)
    {
        return new HakAksesResource($hakAkses);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(HakAksesRequest $request, HakAkses $hakAkses)
    {
        $hakAkses->update($request->validated());

        return response()->json([
            'message' => 'Data hak akses berhasil diupdate.',
            'data' => new HakAksesResource($hakAkses),
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(HakAkses $hakAkses)
    {
        $hakAkses->delete();

        return response()->json([
            'message' => 'Data hak akses berhasil dihapus.',
        ]);
    }
}