<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Prescription;

/**
 * @OA\Tag(name="Prescriptions", description="Manage prescriptions")
 */
class PrescriptionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    /**
     * @OA\Get(
     *   path="/api/v1/prescriptions",
     *   summary="List prescriptions",
     *   tags={"Prescriptions"},
     *   security={{"sanctum":{}}},
     *   @OA\Response(response=200, description="OK")
     * )
     */
    public function index() { return Prescription::with(['doctor','patient','appointment'])->latest()->paginate(10); }

    /**
     * Store a newly created resource in storage.
     */
    /**
     * @OA\Post(
     *   path="/api/v1/prescriptions",
     *   summary="Create prescription",
     *   tags={"Prescriptions"},
     *   security={{"sanctum":{}}},
     *   @OA\RequestBody(
     *     required=true,
     *     @OA\MediaType(mediaType="application/json",
     *       @OA\Schema(
     *         required={"appointment_id","doctor_id","patient_id","medication"},
     *         @OA\Property(property="appointment_id", type="integer", example=12),
     *         @OA\Property(property="doctor_id", type="integer", example=3),
     *         @OA\Property(property="patient_id", type="integer", example=7),
     *         @OA\Property(property="medication", type="string", example="Amoxicillin 500mg"),
     *         @OA\Property(property="dosage", type="string", example="1 capsule"),
     *         @OA\Property(property="frequency", type="string", example="3x daily"),
     *         @OA\Property(property="instructions", type="string", example="After meals for 7 days"),
     *         @OA\Property(property="issued_date", type="string", format="date", example="2025-11-06")
     *       )
     *     )
     *   ),
     *   @OA\Response(response=201, description="Created")
     * )
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'appointment_id' => ['required','exists:appointments,id'],
            'doctor_id' => ['required','exists:doctors,id'],
            'patient_id' => ['required','exists:patients,id'],
            'medication' => ['required','string','max:255'],
            'dosage' => ['nullable','string','max:255'],
            'frequency' => ['nullable','string','max:255'],
            'instructions' => ['nullable','string'],
            'issued_date' => ['nullable','date'],
        ]);
        $prescription = Prescription::create($data);
        return response()->json($prescription->load(['doctor','patient','appointment']), 201);
    }

    /**
     * Display the specified resource.
     */
    /**
     * @OA\Get(
     *   path="/api/v1/prescriptions/{id}",
     *   summary="Get prescription",
     *   tags={"Prescriptions"},
     *   security={{"sanctum":{}}},
     *   @OA\Parameter(name="id", in="path", required=true, @OA\Schema(type="integer")),
     *   @OA\Response(response=200, description="OK")
     * )
     */
    public function show(Prescription $prescription) { return $prescription->load(['doctor','patient','appointment']); }

    /**
     * Update the specified resource in storage.
     */
    /**
     * @OA\Patch(
     *   path="/api/v1/prescriptions/{id}",
     *   summary="Update prescription",
     *   tags={"Prescriptions"},
     *   security={{"sanctum":{}}},
     *   @OA\Parameter(name="id", in="path", required=true, @OA\Schema(type="integer")),
     *   @OA\RequestBody(@OA\MediaType(mediaType="application/json", @OA\Schema(
     *     @OA\Property(property="medication", type="string"),
     *     @OA\Property(property="dosage", type="string"),
     *     @OA\Property(property="frequency", type="string"),
     *     @OA\Property(property="instructions", type="string"),
     *     @OA\Property(property="issued_date", type="string", format="date")
     *   ))),
     *   @OA\Response(response=200, description="OK")
     * )
     */
    public function update(Request $request, Prescription $prescription)
    {
        $data = $request->validate([
            'appointment_id' => ['sometimes','exists:appointments,id'],
            'doctor_id' => ['sometimes','exists:doctors,id'],
            'patient_id' => ['sometimes','exists:patients,id'],
            'medication' => ['sometimes','string','max:255'],
            'dosage' => ['nullable','string','max:255'],
            'frequency' => ['nullable','string','max:255'],
            'instructions' => ['nullable','string'],
            'issued_date' => ['nullable','date'],
        ]);
        $prescription->update($data);
        return response()->json($prescription->load(['doctor','patient','appointment']));
    }

    /**
     * Remove the specified resource from storage.
     */
    /**
     * @OA\Delete(
     *   path="/api/v1/prescriptions/{id}",
     *   summary="Delete prescription",
     *   tags={"Prescriptions"},
     *   security={{"sanctum":{}}},
     *   @OA\Parameter(name="id", in="path", required=true, @OA\Schema(type="integer")),
     *   @OA\Response(response=204, description="No Content")
     * )
     */
    public function destroy(Prescription $prescription)
    {
        $prescription->delete();
        return response()->json(status: 204);
    }
}
