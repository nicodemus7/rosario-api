<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Traits\CodeTrait;

class OrderController extends Controller
{
    use CodeTrait;

    public function index(Request $request)
    {
        // Eager load the client and payments so the frontend can edit orders with payment info
        $query = Order::with(['client', 'payments']);

        if ($request->filled('code')) {
            $query->where('code', 'like', '%' . $request->code . '%');
        }

        if ($request->filled('state')) {
            $query->where('state', $request->state);
        }

        if ($request->filled('detail')) {
            $query->where('detail', 'like', '%' . $request->detail . '%');
        }

        if ($request->filled('date_end_start')) {
            $query->whereDate('date_end', '>=', $request->date_end_start);
        }

        if ($request->filled('date_end_end')) {
            $query->whereDate('date_end', '<=', $request->date_end_end);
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

        $orders = $query->paginate(10);

        return response()->json($orders);
    }

    public function store(Request $request)
    {
        $code = $this->generateCode('work_orders', 'O');
        $request->merge(['code' => $code]);
        $request->merge(['state' => Order::$PENDING]);
        $request->validate([
            'code'      => 'required|string',
            'detail'    => 'required|string',
            'date_end'  => 'required|date',
            'total'     => 'required|integer',
            'state'     => 'required|string',
            'client_id' => 'required|exists:clients,id',
            'user_id'   => 'required|exists:users,id',
        ]);

        $order = Order::create(
            $request->only([
                'code',
                'detail',
                'date_end',
                'total',
                'state',
                'client_id',
                'user_id'
            ])
        );

        return response()->json($order, 201);
    }

    public function show($id)
    {
        $order = Order::with(['client', 'payments'])->findOrFail($id);

        return response()->json($order);
    }

    public function update(Request $request, $id)
    {
        $order = Order::findOrFail($id);

        $request->validate([
            'detail' => 'required|string',
            'date_end' => 'required|date',
            'total' => 'required|integer',
            'state' => 'required|string',
        ]);

        $order->update($request->only(['code', 'detail', 'date_end', 'total', 'state', 'client_id']));

        return response()->json($order);
    }

    public function delete($id)
    {
        $order = Order::findOrFail($id);
        $order->delete();

        return response()->json(['message' => 'Order deleted successfully']);
    }

    public function cancel($id)
    {
        $order = Order::findOrFail($id);
        $order->state = Order::$CANCELED;
        $order->save();

        return response()->json(['message' => 'Order canceled successfully']);
    }
}
