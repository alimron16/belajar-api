<?php

namespace App\Http\Controllers;
use App\Models\BukuTamu;
use Dotenv\Parser\Entry;
use Illuminate\Http\Request;

class BukuTamuController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $entries = BukuTamu::orderBy('tanggal', 'desc')->get();
        return response()->json($entries, 200);

    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'nama' => 'required|string|max:25',
            'email' => 'required|email|max:25'| notNullValue(),
            'pesan' => 'required|string',
        ]);

        $entry = BukuTamu::create($validatedData);

        return response()->json($entry, 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $entry = BukuTamu::findOrFail($id);
        return response()->json($entry, 200);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
       $entry = BukuTamu::findOrFail($id);
       
       $validated = $request->validate([
           'nama' => 'sometimes|required|string|max:25',
           'email' => 'sometimes|required|email|max:25',
           'pesan' => 'sometimes|required|string',
       ]);
         $entry->update($validated);
            return response()->json($entry, 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $entry = BukuTamu::findOrFail($id);
        $entry->delete();
        return response()->json(null, 204);
    }
}
