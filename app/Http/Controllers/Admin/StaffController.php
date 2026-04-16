<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Staff;
use Illuminate\Http\Request;

class StaffController extends Controller
{
    public function index(Request $request)
    {
        $staff = Staff::query()
            ->paginate($request->input('per_page', 10));
        return response()->json($staff);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:staff,email',
            'role' => 'required|string|max:50',
            'status' => 'boolean',
        ]);
        $staff = Staff::create($data);
        return response()->json(['status' => true, 'message' => 'Staff created', 'data' => $staff], 201);
    }

    public function show(Staff $staff)
    {
        return response()->json($staff);
    }

    public function update(Request $request, Staff $staff)
    {
        $data = $request->validate([
            'name' => 'sometimes|required|string|max:255',
            'email' => 'sometimes|email|unique:staff,email,'.$staff->id,
            'role' => 'sometimes|required|string|max:50',
            'status' => 'boolean',
        ]);
        $staff->update($data);
        return response()->json(['status' => true, 'message' => 'Staff updated', 'data' => $staff]);
    }

    public function destroy(Staff $staff)
    {
        $staff->delete();
        return response()->json(['status' => true, 'message' => 'Staff deleted']);
    }
}
