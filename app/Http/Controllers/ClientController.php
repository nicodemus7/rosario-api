<?php

namespace App\Http\Controllers;

use App\Models\Client;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ClientController extends Controller
{
    public function index(Request $request)
    {
        $query = Client::query();

        if ($request->filled('ci')) {
            $query->where('ci', 'like', '%' . $request->ci . '%');
        }

        if ($request->filled('first_name')) {
            $query->where('first_name', 'like', '%' . $request->first_name . '%');
        }

        if ($request->filled('last_name')) {
            $query->where('last_name', 'like', '%' . $request->last_name . '%');
        }

        if ($request->filled('client')) {
            $clientSearch = $request->client;
            $clientSearch = str_replace(' ', '%', $clientSearch);
            $query->where(DB::raw("CONCAT(first_name, ' ', last_name)"), 'LIKE', "%{$clientSearch}%");
        }

        if ($request->filled('reliability_status')) {
            $query->where('reliability_status', $request->reliability_status);
        }

        $sortBy = $request->input('sort_by', 'id');
        $sortOrder = $request->input('sort_order', 'desc');

        $query->orderBy($sortBy, $sortOrder);

        $clients = $query->paginate(10);

        return response()->json($clients);
    }

    public function store(Request $request)
    {
        $request->validate([
            'ci' => 'required|string',
            'first_name' => 'required|string',
            'last_name' => 'required|string',
            'reliability_status' => 'required|string',
            'status' => 'required|string',
        ]);

        $client = Client::create($request->all());

        return response()->json($client, 201);
    }

    public function update(Request $request, $id)
    {
        $client = Client::findOrFail($id);

        $client->update($request->all());

        return response()->json($client);
    }

    public function delete($id)
    {
        $client = Client::findOrFail($id);
        $client->delete();

        return response()->json(['message' => 'Client deleted successfully']);
    }
}
