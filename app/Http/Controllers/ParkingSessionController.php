<?php

namespace App\Http\Controllers;

use App\Models\ParkingSession;
use Illuminate\Http\Request;

class ParkingSessionController extends Controller
{
    public function index(Request $request)
    {
        $filters = $request->validate([
            'plate_number' => ['nullable', 'string', 'max:20'],
            'status' => ['nullable', 'in:active,completed'],
            'payment_method' => ['nullable', 'in:Cash,Card,E-wallet'],
        ]);

        // with() is eager load to avoid repeated queries
        $query = ParkingSession::query()
            ->with(['entryHandler', 'exitHandler', 'pricingVersionRule']);

        // Search by plate number
        if (!empty($filters['plate_number'])) {
            $query->where(
                'plate_number',
                'like',
                '%' . $filters['plate_number'] . '%'
            );
        }

        // Filter by session status
        if (($filters['status'] ?? null) === 'active') {
            $query->whereNull('exit_time');
        } elseif (($filters['status'] ?? null) === 'completed') {
            $query->whereNotNull('exit_time');
        }

        // Filter by payment method
        if (!empty($filters['payment_method'])) {
            $query->where('payment_method', $filters['payment_method']);
        }

        $sessions = $query
            ->orderBy('entry_time', 'desc')
            ->paginate(10)
            ->withQueryString(); // Preserve filters when navigating between pages

        return view('sessions.index', compact(
            'sessions',
            'filters'
        ));
    }

    public function show(int $sessionId)
    {
        // $session = ParkingSession::findOrFail($sessionId);
        $session = ParkingSession::with([
            'entryHandler',
            'exitHandler',
            'pricingVersion',
            'pricingVersionRule',
        ])->findOrFail($sessionId);

        $duration = $session->entry_time->diff(
            $session->exit_time ?? now()
        );

        return view('sessions.show', compact(
            'session',
            'duration'
        ));
    }
}
