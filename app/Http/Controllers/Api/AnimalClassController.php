<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\AnimalClass;
use Illuminate\Http\Request;

class AnimalClassController extends Controller
{
    // GET: Tampilkan semua Class beserta Subfilum induknya
    public function index()
    {
        $classes = AnimalClass::with('subfilum')->get();

        return response()->json([
            'status' => true,
            'message' => 'List Data Class',
            'data' => $classes
        ], 200);
    }

    // POST: Tambah Class baru (Wajib isi subfilum_id)
    public function store(Request $request)
    {
        $validated = $request->validate([
            'subfilum_id' => 'required|exists:subfilums,id', // Validasi: ID Subfilum harus ada di tabel subfilums
            'name' => 'required|string|max:255',
            'description' => 'nullable|string'
        ]);

        $animalClass = AnimalClass::create($validated);

        return response()->json([
            'status' => true,
            'message' => 'Class berhasil ditambahkan',
            'data' => $animalClass
        ], 201);
    }

    // Tambahkan function show, update, destroy jika perlu...
}