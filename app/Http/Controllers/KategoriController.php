<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

use App\Models\Kategori;

class KategoriController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $kategori = Kategori::get();

        return response()->json([
            'status' => 'success',
            'data' => $kategori
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // validasi form
        $validator = Validator::make($request->all(), [
            'nama_kategori' => 'required'
        ]);

        // cek jika ada error validasi
        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'error' => $validator->errors()
            ], 422);
        }

        // menyimpan data
        $kategori = new Kategori();
        $kategori->fill($request->all());
        $simpan = $kategori->save();

        if ($simpan) {
            return response()->json([
                'status' => 'success'
            ], 201);
        } else {
            return response()->json([
                'status' => 'error',
                'error' => 'gagal menyimpan data'
            ], 422);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $kategori = Kategori::find($id);

        if (!$kategori) {
            return response()->json([
                'status' => 'error',
                'error' => 'data tidak ditemukan'
            ], 422);
        }

        return response()->json([
            'status' => 'success',
            'data' => $kategori
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        // cari data berdasarkan id
        $kategori = Kategori::find($id);

        // jika data tidak ditemukan
        if (!$kategori) {
            return response()->json([
                'status' => 'error',
                'error' => 'data tidak ditemukan'
            ], 422);
        }

        // validasi form
        $validator = Validator::make($request->all(), [
            'nama_kategori' => 'required'
        ]);

        // cek jika ada error validasi
        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'error' => $validator->errors()
            ], 422);
        }

        // update data
        $kategori->fill($request->all());
        $update = $kategori->save();

        if ($update) {
            return response()->json([
                'status' => 'success'
            ]);
        } else {
            return response()->json([
                'status' => 'error',
                'error' => 'gagal mengupdate data'
            ], 422);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        // cari data berdasarkan id
        $kategori = Kategori::find($id);

        // jika data tidak ditemukan
        if (!$kategori) {
            return response()->json([
                'status' => 'error',
                'error' => 'data tidak ditemukan'
            ], 422);
        }

        $hapus = $kategori->delete();

        if ($hapus) {
            return response()->json([
                'status' => 'success'
            ]);
        } else {
            return response()->json([
                'status' => 'error',
                'error' => 'gagal menghapus data'
            ], 422);
        }
    }
}