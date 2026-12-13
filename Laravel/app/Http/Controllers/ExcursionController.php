<?php

namespace App\Http\Controllers;

use App\Models\Excursion;
use Illuminate\Http\Request;
use App\Services\FilterPaginationService;

class ExcursionController extends Controller
{
    public function index(
    Request $request,
    FilterPaginationService $service
) {
    $result = $service->paginate(
        Excursion::with(['route', 'guide']),
        $request,
        [
            'id' => 'integer',
            'name' => 'string',
            'date' => 'date',
            'price' => 'decimal',
            'route_id' => 'integer',
            'guide_id' => 'integer',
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
            'date' => 'required|date',
            'price' => 'required|numeric|min:0|max:99999999.99',
            'route_id' => 'required|integer|exists:routes,id',
            'guide_id' => 'required|integer|exists:guides,id',
        ]);

        $excursion = Excursion::create($data);

        return response()->json(
            $excursion->load(['route', 'guide']), 201
        );
    }

    public function show(string $id)
    {
        $excursion = Excursion::with(['route', 'guide'])
            ->findOrFail($id);

        return response()->json($excursion);
    }

    public function update(Request $request, string $id)
    {
        $excursion = Excursion::findOrFail($id);

        $data = $request->validate([
            'name' => 'sometimes|required|string|max:150',
            'date' => 'sometimes|required|date',
            'price' => 'sometimes|required|numeric|min:0|max:99999999.99',
            'route_id' => 'sometimes|required|integer|exists:routes,id',
            'guide_id' => 'sometimes|required|integer|exists:guides,id',
        ]);

        $excursion->update($data);

        return response()->json(
            $excursion->load(['route', 'guide'])
        );
    }

    public function destroy(string $id)
    {
        $excursion = Excursion::findOrFail($id);

        if ($excursion->bookings()->exists()) {
            return response()->json([
                'message' => 'Excursion has bookings'
            ], 409);
        }

        $excursion->delete();

        return response()->json([
            'message' => 'Excursion deleted'
        ]);
    }
}