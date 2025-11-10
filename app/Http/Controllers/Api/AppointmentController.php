<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Appointment;

class AppointmentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index() { return Appointment::with(['doctor','patient'])->latest('scheduled_at')->paginate(10); }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'doctor_id' => ['required','exists:doctors,id'],
            'patient_id' => ['required','exists:patients,id'],
            'scheduled_at' => ['required','date','after:now'],
            'status' => ['nullable','in:scheduled,completed,cancelled'],
            'notes' => ['nullable','string'],
        ]);
        $appointment = Appointment::create($data);
        return response()->json($appointment->load(['doctor','patient']), 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Appointment $appointment) { return $appointment->load(['doctor','patient']); }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Appointment $appointment)
    {
        $data = $request->validate([
            'doctor_id' => ['sometimes','exists:doctors,id'],
            'patient_id' => ['sometimes','exists:patients,id'],
            'scheduled_at' => ['sometimes','date'],
            'status' => ['sometimes','in:scheduled,completed,cancelled'],
            'notes' => ['nullable','string'],
        ]);
        $appointment->update($data);
        return response()->json($appointment->load(['doctor','patient']));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Appointment $appointment)
    {
        $appointment->delete();
        return response()->json(status: 204);
    }
}
