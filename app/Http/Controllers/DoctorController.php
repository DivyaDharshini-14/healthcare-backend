<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use Illuminate\Http\Request;

class DoctorController extends Controller
{
    /**
     * Doctor: View only assigned appointments
     */
    public function appointments(Request $request)
    {
        $doctor = $request->user();

        $appointments = Appointment::where('doctor_id', $doctor->id)
            ->latest()
            ->get();

        return response()->json([
            'appointments' => $appointments
        ]);
    }
}
