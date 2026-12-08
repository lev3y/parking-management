<?php

namespace App\Http\Controllers;

use App\Models\ParkingCapacity;
use App\Models\ParkingSession;
use App\Models\PricingVersion;
use App\Services\ParkingFeeCalculator;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Contracts\Encryption\DecryptException;
use Illuminate\Support\Facades\DB;
use JsonException;

class ParkingSessionController extends Controller
{
    public function index(Request $request)
    {
        $filters = $request->validate([
            'plate_number' => ['nullable', 'string', 'max:20'],
            'status' => ['nullable', 'in:active,completed'],
            'payment_method' => ['nullable', 'in:Cash,Card,E-wallet'],
            'sort' => ['nullable', 'in:entry_desc,entry_asc,exit_desc,exit_asc'],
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

        // Sorting
        $sort = $filters['sort'] ?? 'entry_desc';
        if ($sort === 'entry_asc') {
            $query->orderBy('entry_time', 'asc');
        } elseif ($sort === 'exit_asc') {
            $query->orderBy('exit_time', 'asc');
        } elseif ($sort === 'exit_desc') {
            $query->orderBy('exit_time', 'desc');
        } else {
            $query->orderBy('entry_time', 'desc');
        }

        $sessions = $query
            ->paginate(10)
            ->withQueryString(); // Preserve filters when navigating between pages

        $currentPricingVersion = PricingVersion::where('is_current', true)
            ->firstOrFail();

        return view('sessions.index', compact(
            'sessions',
            'filters',
            'currentPricingVersion'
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
        // Protect session id and timestamp before passing to the form
        // This data is passed to form as hidden input
        $checkoutTimeToken = Crypt::encryptString(
            json_encode([
                'session_id' => $session->id,
                'checkout_time' => $checkoutTime->toDateTimeString(),
            ])
        );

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

    public function completeCheckout(
        Request $request,
        int $sessionId,
        ParkingFeeCalculator $calculator
    ) {
        // Validate input
        $validated = $request->validate([
            'category' => ['required', 'string', 'max:100'],
            'payment_method' => ['required', 'in:Cash,Card,E-wallet'],
            'checkout_time' => ['required', 'string'],
        ]);

        // Decrypt checkout session id & timestamp to ensure integrity
        try {
            $checkoutData = json_decode(
                Crypt::decryptString($validated['checkout_time']),
                true, // return associate php array
                512, // max nesting depth
                JSON_THROW_ON_ERROR
            );

            abort_if(
                !is_array($checkoutData)
                    || !isset($checkoutData['session_id'], $checkoutData['checkout_time'])
                    || !is_int($checkoutData['session_id'])
                    || !is_string($checkoutData['checkout_time']),
                422,
                'Invalid checkout token'
            );

            abort_if(
                $checkoutData['session_id'] !== $sessionId,
                422,
                'Checkout token does not match this parking session'
            );

            $checkoutTime = Carbon::parse($checkoutData['checkout_time']);

        } catch (DecryptException | JsonException $e) {
            abort(422, 'Invalid checkout token. Please reopen checkout');
        }

        // Process checkout in a database transaction
        DB::transaction(function () use (
            $sessionId,
            $validated,
            $checkoutTime,
            $calculator
        ) {
            // Get session and its pricing version
            $session = ParkingSession::with([
                'pricingVersion',
            ])->findOrFail($sessionId);

            abort_if(
                $session->pricingVersion === null,
                422,
                'Pricing version not found for this session'
            );

            // Ensure session is still active
            abort_if(
                $session->exit_time !== null,
                403,
                'This parking session has already been completed'
            );

            // Validate checkout timestamp
            abort_if(
                $checkoutTime->lessThan($session->entry_time)
                    || $checkoutTime->greaterThan(now()),
                422,
                'Invalid checkout timestamp'
            );

            // Find category in the locked pricing version
            $rule = $session->pricingVersion->pricingVersionRules()
                ->where('category', $validated['category'])
                ->first();

            abort_if(
                $rule === null,
                422,
                'Invalid customer category for this pricing version'
            );

            // Calculate parking charges using backend data
            $totalMinutes = (int) $session->entry_time->diffInMinutes($checkoutTime);
            $chargesInCents = $calculator->calculate($totalMinutes, $rule);

            // Complete parking session
            $session->pricing_version_rule_id = $rule->id;
            $session->exit_time = $checkoutTime;
            $session->exit_handle_by = Auth::id();
            $session->updated_by = Auth::id(); // updated at handled by laravel
            $session->total_charges = $chargesInCents / 100;
            $session->payment_method = $validated['payment_method'];
            $session->payment_status = 'Paid';

            $session->save();
        });

        return redirect()
            ->route('sessions.show', $sessionId)
            ->with('success', 'Payment recorded and parking session completed successfully');
    }

    public function checkin (Request $request) {
        $role = Auth::user()->role;
        abort_unless(in_array($role, ['Admin', 'Operator'], true), 403);

         // Reject if no more available spaces
        $capacity = ParkingCapacity::firstOrFail();
        $availableSpaces = $capacity->total_spaces
            - $capacity->unavailable_spaces
            - ParkingSession::whereNull('exit_time')->count();
        if ($availableSpaces <= 0) {
            return back()
                ->withErrors([
                    'parking_full' => 'No more available spaces'
                ]);
        }

        $request->merge([
            'checkin_plate_number' => strtoupper(trim((string) $request->input('checkin_plate_number')))
        ]);

        $rules = [
            'checkin_plate_number' => [
                'required',
                'string',
                'max:20',
                'regex:/^[A-Z0-9]+$/',
            ],
            'note' => ['nullable', 'string', 'max:500']
        ];

        // Only Admin can edit time
        if ($role === 'Admin' ) {
            $rules['entry_time'] = ['nullable', 'date', 'before_or_equal:now'];
        }

        $validated = $request->validate($rules);

        // Prevent duplicate active session for same plate number
        $duplicate = ParkingSession::where('plate_number', $validated['checkin_plate_number'])
            ->whereNull('exit_time')
            ->first();

        if ($duplicate) {
            return back()
                ->withErrors([
                    'checkin_plate_number'
                    => $validated['checkin_plate_number'] . ' already has an active parking session'
                ])
                ->withInput();
        }

        // If all good, save the data
        $pricingVersion = PricingVersion::where('is_current', true)
            ->firstOrFail();

        $session = new ParkingSession();
        $session->plate_number = $validated['checkin_plate_number'];
        $session->note = $validated['note'] ?? null;
        $session->pricing_version_id = $pricingVersion->id;
        $session->payment_status = 'Pending';
        $session->entry_handle_by = Auth::id();

        $session->entry_time = $role === 'Admin' && !empty($validated['entry_time'])
            ? $validated['entry_time']
            : now();

        $session->save();

        return redirect()
            ->route('sessions.show', $session->id)
            ->with('success', 'Parking session registered successfully');
    }
}
