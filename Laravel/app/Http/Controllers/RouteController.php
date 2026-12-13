<?php

namespace App\Http\Controllers;

use App\Models\Route;
use Illuminate\Http\Request;
use App\Services\FilterPaginationService;

class RouteController extends Controller
{
    public function index(
    Request $request,
    FilterPaginationService $service
) {
    $result = $service->paginate(
        Route::query(),
        $request,
        [
            'id' => 'integer',
            'name' => 'string',
            'description' => 'string',
            'destination' => 'string',
            'duration' => 'integer',
            'created_at' => 'date',
            'updated_at' => 'date',
        ]
    );

    return response()->json($result);
}

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:150',
            'description' => 'required|string',
            'destination' => 'required|string|max:150',
            'duration' => 'required|integer|min:1',
        ]);

        $route = Route::create($data);

        return response()->json($route, 201);
    }

    public function show(string $id)
    {
        $route = Route::findOrFail($id);

        return response()->json($route);
    }

    public function update(Request $request, string $id)
    {
        $route = Route::findOrFail($id);

        $data = $request->validate([
            'name' => 'sometimes|required|string|max:150',
            'description' => 'sometimes|required|string',
            'destination' => 'sometimes|required|string|max:150',
            'duration' => 'sometimes|required|integer|min:1',
        ]);

        $route->update($data);

        return response()->json($route);
    }

    public function destroy(string $id)
    {
        $route = Route::findOrFail($id);

        if ($route->excursions()->exists()) {
            return response()->json([
                'message' => 'Route has excursions'
            ], 409);
        }

        $route->delete();

        return response()->json([
            'message' => 'Route deleted'
        ]);
    }
}