<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Bed;
use Illuminate\Http\Request;

class BedController extends Controller
{
    public function index(Request $request)
    {
        $beds = Bed::query()
            ->when($request->input('is_available'), fn($q, $v) => $q->where('is_available', (bool)$v))
            ->paginate($request->input('per_page', 10));
        return response()->json($beds);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'room_number' => 'required|string|max:50',
            'is_available' => 'boolean',
        ]);
        $bed = Bed::create($data);
        return response()->json(['status' => true, 'message' => 'Bed created', 'data' => $bed], 201);
    }

    public function show(Bed $bed)
    {
        return response()->json($bed);
    }

    public function update(Request $request, Bed $bed)
    {
        $data = $request->validate([
            'room_number' => 'sometimes|required|string|max:50',
            'is_available' => 'boolean',
        ]);
        $bed->update($data);
        return response()->json(['status' => true, 'message' => 'Bed updated', 'data' => $bed]);
    }

    public function destroy(Bed $bed)
    {
        $bed->delete();
        return response()->json(['status' => true, 'message' => 'Bed deleted']);
    }
}
