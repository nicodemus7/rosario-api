<?php

namespace App\Http\Controllers;

use App\Models\OrderPayment;
use Illuminate\Http\Request;

class PaymentOrderController extends Controller
{
    public function index(Request $request)
    {
        $query = OrderPayment::query();

        if ($request->filled('work_order_id')) {
            $query->where('work_order_id', $request->work_order_id);
        }

        $sortBy = $request->input('sort_by', 'id');
        $sortOrder = $request->input('sort_order', 'desc');

        $query->orderBy($sortBy, $sortOrder);

        $payments = $query->paginate(100);

        return response()->json($payments);
    }

    public function store(Request $request)
    {
        $request->validate([
            'payment' => 'required|integer',
            'work_order_id' => 'required|exists:work_orders,id',
        ]);

        $payment = OrderPayment::create($request->all());

        return response()->json($payment, 201);
    }

    public function update(Request $request, $id)
    {
        $payment = OrderPayment::findOrFail($id);

        $request->validate([
            'payment' => 'required|integer',
        ]);

        $payment->update($request->all());

        return response()->json($payment);
    }

    public function delete($id)
    {
        $payment = OrderPayment::findOrFail($id);
        $payment->delete();

        return response()->json(['message' => 'Payment deleted successfully']);
    }
}
