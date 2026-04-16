<?php

namespace App\Http\Controllers\Doctor;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\Consultation;
use App\Models\Prescription;
use App\Models\Doctor;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ConsultationController extends Controller
{
    protected function getDoctorId(Request $request): int
    {
        $user = $request->user();
        if ($user->doctor) {
            return $user->doctor->id;
        }
        $doctor = Doctor::where('email', $user->email)->firstOrFail();
        return $doctor->id;
    }

    public function store(Request $request)
    {
        $doctorId = $this->getDoctorId($request);

        $data = $request->validate([
            'appointment_id' => ['required', Rule::exists('appointments', 'id')],
            'patient_id' => ['required', Rule::exists('patients', 'id')],
            'diagnosis' => 'nullable|string',
            'notes' => 'nullable|string',
            'medicines' => 'array',
            'medicines.*.medicine_name' => 'required_with:medicines|string',
            'medicines.*.dosage' => 'required_with:medicines|string',
            'medicines.*.duration' => 'required_with:medicines|string',
            'medicines.*.instructions' => 'nullable|string',
        ]);

        $appointment = Appointment::findOrFail($data['appointment_id']);
        if ($appointment->doctor_id !== $doctorId || $appointment->patient_id !== (int) $data['patient_id']) {
            return response()->json(['message' => 'Appointment does not belong to this doctor/patient'], 422);
        }

        $consultation = Consultation::create([
            'appointment_id' => $data['appointment_id'],
            'doctor_id' => $doctorId,
            'patient_id' => $data['patient_id'],
            'diagnosis' => $data['diagnosis'] ?? null,
            'notes' => $data['notes'] ?? null,
            'status' => 'completed',
        ]);

        $prescriptions = [];
        foreach (($data['medicines'] ?? []) as $item) {
            $prescriptions[] = Prescription::create([
                'consultation_id' => $consultation->id,
                'medicine_name' => $item['medicine_name'],
                'dosage' => $item['dosage'],
                'duration' => $item['duration'],
                'instructions' => $item['instructions'] ?? null,
            ]);
        }

        return response()->json([
            'status' => true,
            'message' => 'Consultation Completed',
            'data' => [
                'consultation' => $consultation,
                'prescriptions' => $prescriptions,
            ]
        ], 201);
    }
}
