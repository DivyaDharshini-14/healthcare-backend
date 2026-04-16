<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Patient;
use Illuminate\Http\Request;

class PatientController extends Controller
{
    public function index(Request $request)
    {
        $patients = Patient::query()
            ->paginate($request->input('per_page', 10));
        return response()->json($patients);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:30',
            'age' => 'required|integer|min:0',
            'gender' => 'required|string|max:20',
        ]);
        $patient = Patient::create($data);
        return response()->json(['status' => true, 'message' => 'Patient created', 'data' => $patient], 201);
    }

    public function show(Patient $patient)
    {
        return response()->json($patient);
    }

    public function update(Request $request, Patient $patient)
    {
        $data = $request->validate([
            'name' => 'sometimes|required|string|max:255',
            'phone' => 'sometimes|required|string|max:30',
            'age' => 'sometimes|required|integer|min:0',
            'gender' => 'sometimes|required|string|max:20',
        ]);
        $patient->update($data);
        return response()->json(['status' => true, 'message' => 'Patient updated', 'data' => $patient]);
    }

    public function destroy(Patient $patient)
    {
        $patient->delete();
        return response()->json(['status' => true, 'message' => 'Patient deleted']);
    }
}
