<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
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
        return view('auth.register');
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws ValidationException
     */
    
    public function store(Request $request): RedirectResponse
{
    $domain = config('app.school_email_domain');

    $request->validate([
        'name' => ['required', 'string', 'max:255'],
        'email' => [
            'required', 'string', 'lowercase', 'email', 'max:255',
            'unique:' . User::class,
            'ends_with:' . $domain,
        ],
        'course' => ['required', 'string', 'max:100'],
        'password' => ['required', 'confirmed', Rules\Password::defaults()],
    ], [
        'email.ends_with' => 'Only institutional emails (' . $domain . ') are allowed.',
    ]);

    $user = User::create([
        'name' => $request->name,
        'email' => $request->email,
        'course' => $request->course,
        'role' => 'student',
        'password' => Hash::make($request->password),
    ]);

    event(new Registered($user));
    Auth::login($user);

    return redirect(route('dashboard', absolute: false));
}

    
}
