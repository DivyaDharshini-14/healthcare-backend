<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Bill;
use Illuminate\Http\Request;

class BillController extends Controller
{
    public function index(Request $request)
    {
        $bills = Bill::query()
            ->when($request->input('is_paid'), fn($q, $v) => $q->where('is_paid', (bool)$v))
            ->paginate($request->input('per_page', 10));
        return response()->json($bills);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'patient_id' => 'required|exists:patients,id',
            'amount' => 'required|numeric|min:0',
            'is_paid' => 'boolean',
        ]);
        $bill = Bill::create($data);
        return response()->json(['status' => true, 'message' => 'Bill created', 'data' => $bill], 201);
    }

    public function show(Bill $bill)
    {
        return response()->json($bill);
    }

    public function update(Request $request, Bill $bill)
    {
        $data = $request->validate([
            'patient_id' => 'sometimes|required|exists:patients,id',
            'amount' => 'sometimes|required|numeric|min:0',
            'is_paid' => 'boolean',
        ]);
        $bill->update($data);
        return response()->json(['status' => true, 'message' => 'Bill updated', 'data' => $bill]);
    }

    public function destroy(Bill $bill)
    {
        $bill->delete();
        return response()->json(['status' => true, 'message' => 'Bill deleted']);
    }
}
