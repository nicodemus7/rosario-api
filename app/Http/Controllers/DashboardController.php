<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\History;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function resume(Request $request)
    {
        $date = $request->input('date') ? Carbon::parse($request->input('date')) : Carbon::today();
        $today = $date->toDateString();

        $ordersQuery = Order::whereDate('created_at', $today);
        $totalOrders = $ordersQuery->count();
        $totalAmount = 0;
        if ($totalOrders > 0) {
            $totalAmount = $ordersQuery->sum('jewelry_amount');
        }

        $loansQuery = Order::whereDate('created_at', $today);
        $totalLoans = $loansQuery->count();
        $totalAmount = 0;
        if ($totalLoans > 0) {
            $totalAmount = $loansQuery->sum('jewelry_amount');
        }
        $clients = Client::whereDate('created_at', $today)->count();

        return response()->json([
            'total_orders'          => $totalOrders,
            'total_orders_amount'   => $totalAmount,
            'total_loans'           => $totalLoans,
            'total_loans_amount'    => $totalAmount,
            'total_clients'         => $clients,
        ]);
    }

    public function resumeIncomeAndExpenses(Request $request)
    {
        $date = $request->input('date') ? Carbon::parse($request->input('date')) : Carbon::today();
        $today = $date->toDateString();

        // ingresos
        // payments order
        $wPayments = DB::table('wo_payments')
            ->select(['payment', 'created_at'])
            ->whereDate('created_at', $today)
            ->get();

        // payments loan
        $lPayment = DB::table('l_payments')
            ->select(['payment', 'created_at', 'detail'])
            ->whereDate('created_at', $today)
            ->get();

        // interest loan
        $iPayment = DB::table('li_payments')
            ->select(['payment', 'created_at'])
            ->whereDate('created_at', $today)
            ->get();

        // egresos
        // loans
        $loans = DB::table('loans')
            ->select(['code', 'jewelry_amount', 'detail', 'created_at'])
            ->whereDate('created_at', $today)
            ->where('state', 'A')
            ->get();

        // daily histories
        $histories = DB::table('daily_histories')
            ->select(['amount', 'description', 'created_at', 'type'])
            ->whereDate('created_at', $today)
            ->get();

        return response()->json([
            'w_payments' => $wPayments,
            'l_payments' => $lPayment,
            'li_payments' => $iPayment,
            'loans' => $loans,
            'daily_histories' => $histories
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'amount'        => 'required|integer',
            'description'   => 'required|string',
            'type'          => 'required|string',
            'user_id'       => 'required|exists:users,id',
        ]);

        if ($request->type === 'C') {
            $exist = History::whereDate('created_at', Carbon::today())
                ->where('type', 'C')
                ->exists();

            if ($exist) {
                return response()->json(['message' => 'Ya se ha registrado un Capital para hoy'], 400);
            }
        }

        $history = History::create($request->all());

        return response($history, 201);
    }
}
