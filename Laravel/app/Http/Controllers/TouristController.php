<?php

namespace App\Http\Controllers;

use App\Models\Tourist;
use Illuminate\Http\Request;
use App\Services\FilterPaginationService;

class TouristController extends Controller
{
    public function index(
    Request $request,
    FilterPaginationService $service
) {
    $result = $service->paginate(
        Tourist::query(),
        $request,
        [
            'id' => 'integer',
            'name' => 'string',
            'email' => 'string',
            'phone' => 'string',
            'created_at' => 'date',
            'updated_at' => 'date',
        ]
    );

    return response()->json($result);
}

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email|max:180',
            'phone' => 'required|string|max:30',
        ]);

        $tourist = Tourist::create($data);

        return response()->json($tourist, 201);
    }

    public function show(string $id)
    {
        $tourist = Tourist::findOrFail($id);

        return response()->json($tourist);
    }

    public function update(Request $request, string $id)
    {
        $tourist = Tourist::findOrFail($id);

        $data = $request->validate([
            'name' => 'sometimes|required|string|max:100',
            'email' => 'sometimes|required|email|max:180',
            'phone' => 'sometimes|required|string|max:30',
        ]);

        $tourist->update($data);

        return response()->json($tourist);
    }

    public function destroy(string $id)
    {
        $tourist = Tourist::findOrFail($id);

        if ($tourist->bookings()->exists()) {
            return response()->json([
                'message' => 'Tourist has bookings'
            ], 409);
        }

        $tourist->delete();

        return response()->json([
            'message' => 'Tourist deleted'
        ]);
    }
}