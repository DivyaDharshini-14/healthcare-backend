<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Appointment;
use App\Models\Bed;
use App\Models\Bill;
use App\Models\Doctor;
use App\Models\Service;

class AdminDashboardController extends Controller
{
    public function stats()
    {
        return response()->json([
            'status' => true,
            'data' => [

                'doctors' => User::where('role', 'doctor')->count(),
                'patients' => User::where('role', 'user')->count(),

                'services' => Service::count(),

                'appointments' => Appointment::count(),
                'pending_appointments' => Appointment::where('status', 'pending')->count(),
                'today_appointments' => Appointment::whereDate('appointment_date', now())->count(),

                'available_beds' => Bed::where('is_available', true)->count(),
                'pending_payments' => Bill::where('is_paid', false)->count(),

                'doctors_on_duty' => Doctor::where('is_on_duty', true)->count(),
            ]
        ]);
    }
}