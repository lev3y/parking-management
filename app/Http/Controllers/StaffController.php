<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class StaffController extends Controller
{
    public function index()
    {
        abort_unless(Auth::user()->role === 'Admin', 403);

        $staff = User::where('role', 'Operator')
            ->orderBy('id', 'desc')
            ->paginate(10);

        return view('staff.index', compact('staff'));
    }

    public function update(Request $request, int $userId)
    {
        abort_unless(Auth::user()->role === 'Admin', 403);

        $staff = User::where('role', 'Operator')
            ->findOrFail($userId);

        try {
            $request->merge([
                'name' => trim((string) $request->input('name')),
                'email' => strtolower(trim((string) $request->input('email'))),
            ]);

            $validated = $request->validate([
                'name' => ['required', 'string', 'max:100'],
                'email' => ['required', 'email', 'max:100'],
                'is_active' => ['required', 'in:1,0'],
            ]);
        } catch (ValidationException $e) {
            return back()
                ->withErrors($e->errors())
                ->withInput()
                ->with('modal_mode', 'edit')
                ->with('edit_staff_id', $staff->id);
        }

        $duplicatedEmail = User::where('email', $validated['email'])
            ->where('id', '!=', $staff->id)
            ->exists();

        if ($duplicatedEmail) {
            return back()
                ->withErrors([
                    'email'
                    => $validated['email'] . ' already existed'
                ])
                ->withInput()
                ->with('modal_mode', 'edit')
                ->with('edit_staff_id', $staff->id);
        }

        $staff->name = $validated['name'];
        $staff->email = $validated['email'];
        $staff->is_active = $validated['is_active'] === "1";

        $staff->save();

        return redirect()
            ->route('staff.index')
            ->with('success', 'Staff information updated successfully');
    }

    public function register(Request $request)
    {
        abort_unless(Auth::user()->role === 'Admin', 403);

        try {
            $request->merge([
                'name' => trim((string) $request->input('name')),
                'email' => strtolower(trim((string) $request->input('email'))),
            ]);

            $validated = $request->validate([
                'name' => ['required', 'string', 'max:100'],
                'email' => ['required', 'email', 'max:100'],
                'password' => ['required', 'string', 'min:6', 'max:100', 'confirmed'],
                'is_active' => ['required', 'in:1,0']
            ]);
        } catch (ValidationException $e) {
            return back()
                ->withErrors($e->errors())
                ->withInput()
                ->with('modal_mode', 'add');
        }

        $duplicatedEmail = User::where('email', $validated['email'])
            ->exists();

        if ($duplicatedEmail) {
            return back()
                ->withErrors([
                    'email'
                    => $validated['email'] . ' already existed'
                ])
                ->withInput()
                ->with('modal_mode', 'add');
        }

        $staff = new User();
        $staff->name = $validated['name'];
        $staff->email = $validated['email'];
        $staff->password = $validated['password'];
        $staff->role = 'Operator';
        $staff->is_active = $validated['is_active'] === "1";

        $staff->save();

        return redirect()
            ->route('staff.index')
            ->with('success', 'Staff registered successfully');
    }
}
