<?php

namespace App\Http\Controllers\Doctor;

use App\Http\Controllers\Controller;
use App\Models\Doctor;
use App\Models\DoctorSchedule;
use Illuminate\Http\Request;

class DoctorScheduleController extends Controller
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
        $schedules = DoctorSchedule::where('doctor_id', $doctorId)->get();
        return response()->json($schedules);
    }

    public function store(Request $request)
    {
        $doctorId = $this->getDoctorId($request);
        $data = $request->validate([
            'day_of_week' => 'required|string',
            'start_time' => 'required|date_format:H:i',
            'end_time' => 'required|date_format:H:i|after:start_time',
            'is_available' => 'boolean',
        ]);
        $schedule = DoctorSchedule::create(array_merge($data, ['doctor_id' => $doctorId]));
        return response()->json(['status' => true, 'message' => 'Schedule saved', 'data' => $schedule], 201);
    }
}
