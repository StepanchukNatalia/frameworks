<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use Illuminate\Http\Request;
use App\Services\FilterPaginationService;

class BookingController extends Controller
{
    public function index()
    {
        return response()->json(
            Booking::with([
                'tourist',
                'excursion.route',
                'excursion.guide'
            ])->get()
        );
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'booking_date' => 'required|date',
            'status' => 'required|string|max:50',
            'tourist_id' => 'required|integer|exists:tourists,id',
            'excursion_id' => 'required|integer|exists:excursions,id',
        ]);

        $booking = Booking::create($data);

        return response()->json(
            $booking->load([
                'tourist',
                'excursion.route',
                'excursion.guide'
            ]), 201
        );
    }

    public function show(string $id)
    {
        $booking = Booking::with([
            'tourist',
            'excursion.route',
            'excursion.guide'
        ])->findOrFail($id);

        return response()->json($booking);
    }

    public function update(Request $request, string $id)
    {
        $booking = Booking::findOrFail($id);

        $data = $request->validate([
            'booking_date' => 'sometimes|required|date',
            'status' => 'sometimes|required|string|max:50',
            'tourist_id' => 'sometimes|required|integer|exists:tourists,id',
            'excursion_id' => 'sometimes|required|integer|exists:excursions,id',
        ]);

        $booking->update($data);

        return response()->json(
            $booking->load([
                'tourist',
                'excursion.route',
                'excursion.guide'
            ])
        );
    }

    public function destroy(string $id)
    {
        $booking = Booking::findOrFail($id);

        $booking->delete();

        return response()->json([
            'message' => 'Booking deleted'
        ]);
    }
}