<?php

namespace App\Http\Controllers;

use App\Models\LiPayment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PaymentInterestLoanController extends Controller
{

    public function index(Request $request)
    {
        // Eager load the client so we can display their name
        $query = LiPayment::query();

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

        $payment = LiPayment::create($request->input());

        return response($payment, 201);
    }

    public function delete($id)
    {
        $payment = LiPayment::findOrFail($id);
        $payment->delete();

        return response()->json(['message' => 'Payment Interest deleted successfully']);
    }
}
