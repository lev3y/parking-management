<?php

namespace App\Http\Controllers;

use App\Models\ParkingCapacity;
use App\Models\ParkingSession;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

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
            ->orderBy('exit_time', 'desc')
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

        $totalActiveSessinos = ParkingSession::whereNull('exit_time')
            ->count();
        $totalCompletedSessions = ParkingSession::whereNotNull('exit_time')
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
            'vehiclesActivelyStayedOver72H',
            'totalActiveSessinos',
            'totalCompletedSessions',
        ));
    }

    public function capacityUpdate(Request $request)
    {
        abort_unless(Auth::user()->role === 'Admin', 403);

        $validated = $request->validate([
            'total_spaces' => ['required', 'integer', 'min:0'],
            'unavailable_spaces' => [
                'required',
                'integer',
                'min:0',
                'lte:total_spaces' // less than or equal to value from var
            ],
        ]);

        $capacity = ParkingCapacity::firstOrFail();
        $capacity->total_spaces = $validated['total_spaces'];
        $capacity->unavailable_spaces = $validated['unavailable_spaces'];
        $capacity->updated_by = Auth::id();

        $capacity->save();

        return redirect()
            ->route('dashboard')
            ->with('success', 'Capacity updated successfully');
    }
}
