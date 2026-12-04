<?php

namespace App\Http\Controllers;

use App\Models\ParkingCapacity;
use App\Models\ParkingSession;

class DashboardController extends Controller
{
    public function index()
    {
        $capacity = ParkingCapacity::firstOrFail();

        $totalSpaces = $capacity->total_spaces;
        $unavailableSpaces = $capacity->unavailable_spaces;

        $occupiedSpaces = ParkingSession::whereNull('exit_time')->count();

        $availableSpaces = $totalSpaces - $occupiedSpaces - $unavailableSpaces;

        $activeSessions = ParkingSession::whereNull('exit_time')
            ->orderBy('entry_time', 'desc')
            ->take(5)
            ->get();

        $completedSessions = ParkingSession::whereNotNull('exit_time')
            ->orderBy('exit_tiime', 'desc')
            ->take(5)
            ->get();

        $todayRevenue = ParkingSession::whereDate('exit_time', today())
            ->where('payment_status', 'Paid')
            ->sum('total_charges');

        $vehiclesEnteredToday = ParkingSession::whereDate('entry_time', today())
            ->count();

        $vehiclesExitedToday = ParkingSession::whereDate('exit_time', today())
            ->count();

        $cutoff = now()->subHours(72);
        $vehiclesActivelyStayedOver72H = ParkingSession::whereNull('exit_time')
            ->where('entry_time', '<', $cutoff)
            ->count();

        return view('dashboard', compact(
            'totalSpaces',
            'occupiedSpaces',
            'unavailableSpaces',
            'availableSpaces',
            'activeSessions',
            'completedSessions',
            'todayRevenue',
            'vehiclesEnteredToday',
            'vehiclesExitedToday',
            'vehiclesActivelyStayedOver72H'
        ));
    }
}
