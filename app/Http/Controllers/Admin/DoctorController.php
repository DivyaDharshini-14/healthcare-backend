<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Doctor;
use Illuminate\Http\Request;

class DoctorController extends Controller
{
    public function index(Request $request)
    {
        $doctors = Doctor::query()
            ->when($request->input('department_id'), fn($q, $d) => $q->where('department_id', $d))
            ->when($request->input('is_on_duty'), fn($q, $v) => $q->where('is_on_duty', (bool)$v))
            ->paginate($request->input('per_page', 10));

        return response()->json($doctors);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'nullable|email|unique:doctors,email',
            'phone' => 'nullable|string|max:30',
            'department_id' => 'nullable|exists:departments,id',
            'specialization' => 'nullable|string|max:255',
            'is_on_duty' => 'boolean',
            'status' => 'boolean',
        ]);
        if (!isset($data['speciality']) && isset($data['specialization'])) {
            $data['speciality'] = $data['specialization'];
        }

        $doctor = Doctor::create($data);

        return response()->json(['status' => true, 'message' => 'Doctor created', 'data' => $doctor], 201);
    }

    public function show(Doctor $doctor)
    {
        return response()->json($doctor);
    }

    public function update(Request $request, Doctor $doctor)
    {
        $data = $request->validate([
            'name' => 'sometimes|required|string|max:255',
            'email' => 'nullable|email|unique:doctors,email,'.$doctor->id,
            'phone' => 'nullable|string|max:30',
            'department_id' => 'nullable|exists:departments,id',
            'specialization' => 'nullable|string|max:255',
            'is_on_duty' => 'boolean',
            'status' => 'boolean',
        ]);
        if (!isset($data['speciality']) && isset($data['specialization'])) {
            $data['speciality'] = $data['specialization'];
        }

        $doctor->update($data);

        return response()->json(['status' => true, 'message' => 'Doctor updated', 'data' => $doctor]);
    }

    public function destroy(Doctor $doctor)
    {
        $doctor->delete();
        return response()->json(['status' => true, 'message' => 'Doctor deleted']);
    }
}
