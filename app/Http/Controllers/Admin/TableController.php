<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreTableRequest;
use App\Http\Resources\TableResource;
use App\Models\Table;
use Illuminate\Http\Request;

class TableController extends Controller
{
    public function index(Request $request)
    {
        $query = Table::with('activeOrder');

        if ($request->has('status')) {
            $query->where('status', $request->status);
        }

        if ($request->has('capacity')) {
            $query->where('capacity', '>=', $request->capacity);
        }

        $tables = $query->orderBy('name')->paginate(15);

        return response()->json([
            'data' => TableResource::collection($tables),
            'pagination' => [
                'total' => $tables->total(),
                'current_page' => $tables->currentPage(),
                'last_page' => $tables->lastPage(),
                'per_page' => $tables->perPage(),
            ],
        ]);
    }

    public function store(StoreTableRequest $request)
    {
        $table = Table::create($request->validated());

        return response()->json([
            'message' => 'Table created successfully.',
            'data' => new TableResource($table),
        ], 201);
    }

    public function show(Table $table)
    {
        $table->load('activeOrder', 'orders', 'reservations');

        return response()->json([
            'data' => new TableResource($table),
        ]);
    }

    public function update(StoreTableRequest $request, Table $table)
    {
        $table->update($request->validated());

        return response()->json([
            'message' => 'Table updated successfully.',
            'data' => new TableResource($table),
        ]);
    }

    public function destroy(Table $table)
    {
        $table->delete();

        return response()->json([
            'message' => 'Table deleted successfully.',
        ]);
    }

    public function updateStatus(Request $request, Table $table)
    {
        $request->validate(['status' => 'required|in:available,occupied,reserved,maintenance']);

        $table->update(['status' => $request->status]);

        return response()->json([
            'message' => 'Table status updated.',
            'data' => new TableResource($table),
        ]);
    }
}
