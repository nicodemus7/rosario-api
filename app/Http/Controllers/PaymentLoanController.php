<?php

namespace App\Http\Controllers;

use App\Models\LPayment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PaymentLoanController extends Controller
{

    public function index(Request $request)
    {
        // Eager load the client so we can display their name
        $query = LPayment::query();

        if ($request->filled('loan_id')) {
            $query->where('loan_id', $request->loand_id);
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
            'payment'           => 'required|integer',
            'loan_id'           => 'required|exists:loans,id',
        ]);

        $payment = LPayment::create($request->input());

        return response($payment, 201);
    }

    public function delete($id)
    {
        $payment = LPayment::findOrFail($id);
        $payment->delete();

        return response()->json(['message' => 'Payment deleted successfully']);
    }
}
