<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Appointment;

class AppointmentController extends Controller
{

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email',
            'phone' => 'required',
            'date_pref' => 'required|date',
            'department' => 'required',
        ]);

        Appointment::create($request->all());

        return response()->json([
            'message' => 'Appointment booked successfully'
        ]);
    }
}
