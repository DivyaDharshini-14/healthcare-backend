<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreDepartmentRequest;
use App\Models\Department;
use Illuminate\Http\Request;

class DepartmentController extends Controller
{
    // ✅ INDEX
    public function index(Request $request)
    {
        $departments = Department::query()
            ->when($request->input('status'), function ($query, $status) {
                $query->where('status', $status);
            })
            ->paginate($request->input('per_page', 10));

        return response()->json($departments);
    }

    // ✅ STORE
    public function store(StoreDepartmentRequest $request)
{
    $department = Department::create([
        'name' => $request->name,
        'description' => $request->description,
        'status' => $request->status,
        'created_by' => auth()->id()
    ]);

    return response()->json([
        'status' => true,
        'message' => 'Department created successfully',
        'data' => $department
    ]);
}

// ✅ UPDATE - ADD THIS METHOD
public function update(StoreDepartmentRequest $request, $id)
{
    $department = Department::findOrFail($id);
    
    $department->update([
        'name' => $request->name,
        'description' => $request->description,
        'status' => $request->status
    ]);

    return response()->json([
        'status' => true,
        'message' => 'Department updated successfully',
        'data' => $department
    ]);
}

// ✅ DELETE - ADD THIS METHOD
public function destroy($id)
{
    $department = Department::findOrFail($id);
    $department->delete();

    return response()->json([
        'status' => true,
        'message' => 'Department deleted successfully'
    ]);
}


}