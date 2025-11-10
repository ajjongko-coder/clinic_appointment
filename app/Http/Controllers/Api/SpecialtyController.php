<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Specialty;

class SpecialtyController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index() { return Specialty::paginate(10); }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required','string','max:255','unique:specialties,name'],
            'description' => ['nullable','string'],
        ]);
        $specialty = Specialty::create($data);
        return response()->json($specialty, 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Specialty $specialty) { return $specialty; }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Specialty $specialty)
    {
        $data = $request->validate([
            'name' => ['sometimes','string','max:255','unique:specialties,name,'.$specialty->id],
            'description' => ['nullable','string'],
        ]);
        $specialty->update($data);
        return response()->json($specialty);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Specialty $specialty)
    {
        $specialty->delete();
        return response()->json(status: 204);
    }
}
