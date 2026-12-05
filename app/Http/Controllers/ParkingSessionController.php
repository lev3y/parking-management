<?php

namespace App\Http\Controllers;

use App\Models\ParkingSession;
use App\Services\ParkingFeeCalculator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Crypt;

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

    public function update(Request $request, int $sessionId)
    {
        $session = ParkingSession::findOrFail($sessionId);
        // Only active sessions can be edit
        abort_if($session->exit_time !== null, 403, 'Completed sessions cannot be edited');

        $role = Auth::user()->role;
        abort_unless(in_array($role, ['Admin', 'Operator'], true), 403);

        $request->merge([
            'plate_number' => strtoupper(trim((string) $request->input('plate_number')))
        ]);

        $rules = [
            'plate_number' => [
                'required',
                'string',
                'max:20',
                'regex:/^[A-Z0-9]+$/',
            ],
            'note' => ['nullable', 'string', 'max:500']
        ];

        // Only Admin can edit time
        if ($role === 'Admin') {
            $rules['entry_time'] = ['required', 'date', 'before_or_equal:now'];
        }

        $validated = $request->validate($rules);

        // Prevent duplicate active session for same plate number
        $duplicate = ParkingSession::where('plate_number', $validated['plate_number'])
            ->whereNull('exit_time')
            ->where('id', '!=', $session->id)
            ->exists();

        if ($duplicate) {
            return back()
                ->withErrors([
                    'plate_number'
                    => $validated['plate_number'] . ' already has an active parking session'
                ])
                ->withInput();
        }

        // If all good, update the data
        $session->plate_number = $validated['plate_number'];
        $session->note = $validated['note'] ?? null;
        if ($role === 'Admin') {
            $session->entry_time = $validated['entry_time'];
        }

        $session->updated_by = Auth::user()->id;
        $session->save();

        return redirect()
            ->route('sessions.show', $session->id)
            ->with('success', 'Parking session updated successfully');
    }

    public function checkout(int $sessionId)
    {
        $session = ParkingSession::with([
            'pricingVersion.pricingVersionRules',
        ])->findOrFail($sessionId);

        abort_if(
            $session->exit_time !== null,
            403,
            'This parking session has already been completed.'
        );

        $checkoutTime = now();

        // Calculate duration
        $totalMinutes = (int) $session->entry_time->diffInMinutes($checkoutTime);
        $durationHours = intdiv($totalMinutes, 60);
        $durationMinutes = $totalMinutes % 60;

        $pricingRules = $session->pricingVersion->pricingVersionRules;

        // Prepare pricing data
        $pricingData = $pricingRules->mapWithKeys(function ($rule) {
            return [
                $rule->category => [
                    'first_two_hours_rate' => (float) $rule->first_two_hours_rate,
                    'subsequent_hour_rate' => (float) $rule->subsequent_hour_rate,
                    'max_daily_rate' => (float) $rule->max_daily_rate,
                ],
            ];
        })->all();

        // Protect timestamp before passing to the form
        $checkoutTimeToken = Crypt::encryptString(
            $checkoutTime->toDateTimeString()
        );

        return view('sessions.checkout', compact(
            'session',
            'checkoutTime',
            'checkoutTimeToken',
            'durationHours',
            'durationMinutes',
            'totalMinutes',
            'pricingRules',
            'pricingData'
        ));
    }
}
