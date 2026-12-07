<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Profile;
use App\Models\University;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rules;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {
        // Only active universities, ordered by name
        $universities = University::active()->orderBy('name')->get();

        return view('auth.register', compact('universities'));
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'full_name'     => ['required', 'string', 'max:255'],
            'email'         => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'phone'         => ['nullable', 'string', 'max:20'],
            'university_id' => ['required', 'integer', 'exists:universities,id'],
            'password'      => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        // Wrap in a transaction so user + profile are created atomically
        $user = DB::transaction(function () use ($request) {
            $user = User::create([
                'name'          => $request->full_name,     // keep in sync
                'full_name'     => $request->full_name,
                'email'         => $request->email,
                'phone'         => $request->phone,
                'password'      => $request->password,       // auto-hashed by cast
                'role'          => 'student',
                'university_id' => $request->university_id,
                'is_active'     => true,
            ]);

            // Create an empty profile so the user can edit it later
            Profile::create(['user_id' => $user->id]);

            return $user;
        });

        event(new Registered($user));

        Auth::login($user);

        return redirect(route('dashboard', absolute: false));
    }
}