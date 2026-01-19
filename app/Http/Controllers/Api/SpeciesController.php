<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Species;
use Illuminate\Http\Request;

class SpeciesController extends Controller
{
    public function index()
    {
        // Menampilkan spesies beserta info Class-nya
        $species = Species::with('animalClass')->get();

        return response()->json([
            'status' => true,
            'message' => 'List Data Species',
            'data' => $species
        ], 200);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'animal_class_id' => 'required|exists:animal_classes,id', // Validasi relasi
            'name' => 'required|string|max:255',
            'common_name' => 'nullable|string'
        ]);

        $newSpecies = Species::create($validated);

        return response()->json([
            'status' => true,
            'message' => 'Species berhasil ditambahkan',
            'data' => $newSpecies
        ], 201);
    }
}
