<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\AbsensiRequest;
use App\Http\Resources\AbsensiResource;
use App\Models\Absensi;

class AbsensiApiController extends Controller
{

    public function index()
    {
        $absensi = Absensi::with(['mahasiswa', 'jadwal'])
            ->latest()
            ->get();


        return AbsensiResource::collection($absensi);
    }



    public function store(AbsensiRequest $request)
    {
        $absensi = Absensi::create(
            $request->validated()
        );


        return new AbsensiResource(
            $absensi->load(['mahasiswa','jadwal'])
        );
    }



    public function show($id)
    {
        $absensi = Absensi::with(['mahasiswa','jadwal'])
            ->find($id);


        if (!$absensi) {
            return response()->json([
                'message' => 'Data absensi tidak ditemukan'
            ],404);
        }


        return new AbsensiResource($absensi);
    }



    public function update(AbsensiRequest $request, $id)
    {
        $absensi = Absensi::find($id);


        if (!$absensi) {
            return response()->json([
                'message'=>'Data absensi tidak ditemukan'
            ],404);
        }


        $absensi->update(
            $request->validated()
        );


        return new AbsensiResource(
            $absensi->load(['mahasiswa','jadwal'])
        );
    }



    public function destroy($id)
    {
        $absensi = Absensi::find($id);


        if (!$absensi) {
            return response()->json([
                'message'=>'Data absensi tidak ditemukan'
            ],404);
        }


        $absensi->delete();


        return response()->json([
            'message'=>'Absensi berhasil dihapus'
        ]);
    }

}