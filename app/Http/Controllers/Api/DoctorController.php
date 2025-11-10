<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Doctor;

class DoctorController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index() { return Doctor::with('specialty')->paginate(10); }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required','string','max:255'],
            'email' => ['required','email','unique:doctors,email'],
            'phone' => ['nullable','string','max:32'],
            'specialty_id' => ['required','exists:specialties,id'],
        ]);
        $doctor = Doctor::create($data);
        return response()->json($doctor->load('specialty'), 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Doctor $doctor) { return $doctor->load('specialty'); }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Doctor $doctor)
    {
        $data = $request->validate([
            'name' => ['sometimes','string','max:255'],
            'email' => ['sometimes','email','unique:doctors,email,'.$doctor->id],
            'phone' => ['nullable','string','max:32'],
            'specialty_id' => ['sometimes','exists:specialties,id'],
        ]);
        $doctor->update($data);
        return response()->json($doctor->load('specialty'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Doctor $doctor)
    {
        $doctor->delete();
        return response()->json(status: 204);
    }
}
