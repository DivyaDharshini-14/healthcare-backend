<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    /**
     * Admin: View all appointments
     */
    public function appointments(Request $request)
    {
        $appointments = Appointment::latest()->get();

        return response()->json([
            'appointments' => $appointments
        ]);
    }
}
