<?php

namespace App\Http\Controllers\Doctor;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\Consultation;
use App\Models\Doctor;
use Illuminate\Http\Request;
use Carbon\Carbon;

class DoctorDashboardController extends Controller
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

        $todayAppointments = Appointment::where('doctor_id', $doctorId)
            ->whereDate('appointment_date', Carbon::today())
            ->count();

        $pendingConsultations = Consultation::where('doctor_id', $doctorId)
            ->where('status', 'pending')
            ->count();

        $completedConsultations = Consultation::where('doctor_id', $doctorId)
            ->where('status', 'completed')
            ->count();

        return response()->json([
            'todayAppointments' => $todayAppointments,
            'pendingConsultations' => $pendingConsultations,
            'completedConsultations' => $completedConsultations,
        ]);
    }
}
