<?php

namespace App\Http\Controllers\Doctor;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\Doctor;
use Illuminate\Http\Request;
use Carbon\Carbon;

class DoctorAppointmentController extends Controller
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

    public function index(Request $request)
    {
        $doctorId = $this->getDoctorId($request);
        $appointments = Appointment::with('patient')
            ->where('doctor_id', $doctorId)
            ->whereDate('appointment_date', Carbon::today())
            ->orderBy('appointment_date')
            ->get();

        return response()->json($appointments);
    }
}
