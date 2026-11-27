<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreReservationRequest;
use App\Models\Reservation;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;

class ReservationController extends Controller
{
    public function store(StoreReservationRequest $request): JsonResponse|RedirectResponse
    {
        $reservation = Reservation::create([
            ...$request->validated(),
            'status' => 'confirmed',
        ]);

        $bookingCode = 'RES-'.str_pad((string) $reservation->id, 4, '0', STR_PAD_LEFT);
        $formattedDate = $reservation->visit_date->translatedFormat('d M Y');

        $message = "Terima kasih, {$reservation->guest_name}. Meja Anda di area {$reservation->seating_area} untuk {$reservation->guest_count} orang pada {$formattedDate} pukul {$reservation->visit_time} WIB telah tercatat ({$bookingCode}).";

        if ($request->expectsJson()) {
            return response()->json([
                'message' => $message,
                'reservation' => [
                    'code' => $bookingCode,
                    'guest_name' => $reservation->guest_name,
                    'visit_date' => $formattedDate,
                    'visit_time' => $reservation->visit_time,
                    'guest_count' => $reservation->guest_count,
                    'seating_area' => $reservation->seating_area,
                ],
            ], 201);
        }

        return redirect('/#reservasi')->with('reservation_success', $message);
    }
}
