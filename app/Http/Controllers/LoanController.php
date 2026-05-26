<?php

namespace App\Http\Controllers;

use App\Models\Loan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Traits\CodeTrait;
use Illuminate\Support\Facades\Auth;

class LoanController extends Controller
{
    use CodeTrait;

    public function index(Request $request)
    {
        // Eager load the client so we can display their name
        $query = Loan::with(['client', 'payments', 'paymentsInterest']);

        if ($request->filled('code')) {
            $query->where('code', 'like', '%' . $request->code . '%');
        }

        if ($request->filled('state')) {
            $query->where('state', $request->state);
        }

        if ($request->filled('detail')) {
            $query->where('detail', 'like', '%' . $request->detail . '%');
        }

        if ($request->filled('date_end')) {
            $query->whereDate('date_end', $request->date_end);
        }

        if ($request->filled('client')) {
            $clientSearch = $request->client;
            $query->whereHas('client', function ($q) use ($clientSearch) {
                $clientSearch = str_replace(' ', '%', $clientSearch);
                $q->where(DB::raw("CONCAT(first_name, ' ', last_name)"), 'LIKE', "%{$clientSearch}%");
            });
        }

        $sortBy = $request->input('sort_by', 'id');
        $sortOrder = $request->input('sort_order', 'desc');

        $query->orderBy($sortBy, $sortOrder);

        $loans = $query->paginate(20);

        return response()->json($loans);
    }

    public function store(Request $request)
    {
        $code = $this->generateCode('loans', 'P');
        $request->merge(['code' => $code]);
        $request->merge(['state' => Loan::$PENDING]);
        $request->merge(['user_id' => Auth::user()->id]);

        $request->validate([
            'code'              => 'required|string',
            'weight'            => 'required|numeric|between:0,99999999.99',
            'jewelry_amount'    => 'required|integer|between:1,99999999',
            'interest'          => 'required|integer|between:1,9999999',
            'detail'            => 'required|string',
            'date_end'          => 'required|date',
            'client_id'         => 'required|exists:clients,id',
            'user_id'           => 'required|exists:users,id',
        ]);

        $loan = Loan::create(
            $request->only([
                'code',
                'weight',
                'jewelry_amount',
                'interest',
                'detail',
                'date_end',
                'client_id',
                'user_id',
                'state',
            ])
        );
        $loan->load(['client', 'payments', 'paymentsInterest']);
        return response($loan, 201);
    }

    public function show(Request $request, $id)
    {
        $loan = Loan::findOrFail($id);
        $loan->load(['client', 'payments']);
        return response()->json($loan);
    }

    public function update(Request $request, $id)
    {
        $loan = Loan::findOrFail($id);

        $loan->update(
            $request->only([
                'weight',
                'jewelry_amount',
                'interest',
                'detail',
                'date_end',
            ])
        );

        $loan->load(['client', 'payments', 'paymentsInterest']);

        return response()->json($loan);
    }

    public function delete($id)
    {
        $loan = Loan::findOrFail($id);
        $loan->delete();

        return response()->json(['message' => 'Loan deleted successfully']);
    }

    public function proceedToMelt($id)
    {
        $loan = Loan::findOrFail($id);
        $loan->state = Loan::$MELTED;
        $loan->save();

        return response(['message' => 'Loan marked as ended'], 201);
    }
}
