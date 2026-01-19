<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Subfilum;
use Illuminate\Http\Request;

class SubfilumController extends Controller
{
    // GET: Ambil semua data
    public function index()
    {
        // Mengambil data subfilum beserta class di dalamnya
        $subfilums = Subfilum::with('animalClasses.species')->get();
        
        return response()->json([
            'status' => true,
            'message' => 'List Data Subfilum',
            'data' => $subfilums
        ], 200);
    }

    // POST: Tambah data baru
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string'
        ]);

        $subfilum = Subfilum::create($validated);

        return response()->json([
            'status' => true,
            'message' => 'Subfilum berhasil dibuat',
            'data' => $subfilum
        ], 201);
    }
    
    // Kamu bisa tambahkan function show, update, destroy di sini...
}
