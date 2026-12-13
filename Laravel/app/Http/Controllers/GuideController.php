<?php

namespace App\Http\Controllers;

use App\Models\Guide;
use Illuminate\Http\Request;

class GuideController extends Controller
{
    public function index()
    {
        return response()->json(Guide::all());
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email|max:180',
            'phone' => 'required|string|max:30',
            'language' => 'required|string|max:100',
        ]);

        $guide = Guide::create($data);

        return response()->json($guide, 201);
    }

    public function show(string $id)
    {
        $guide = Guide::findOrFail($id);

        return response()->json($guide);
    }

    public function update(Request $request, string $id)
    {
        $guide = Guide::findOrFail($id);

        $data = $request->validate([
            'name' => 'sometimes|required|string|max:100',
            'email' => 'sometimes|required|email|max:180',
            'phone' => 'sometimes|required|string|max:30',
            'language' => 'sometimes|required|string|max:100',
        ]);

        $guide->update($data);

        return response()->json($guide);
    }

    public function destroy(string $id)
    {
        $guide = Guide::findOrFail($id);

        if ($guide->excursions()->exists()) {
            return response()->json([
                'message' => 'Guide has excursions'
            ], 409);
        }

        $guide->delete();

        return response()->json([
            'message' => 'Guide deleted'
        ]);
    }
}