<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class TechnicianRegisterController extends Controller
{
    /**
     * Show the technician registration form.
     */
    public function create()
    {
        return view('auth.technician-register');
    }

    /**
     * Handle an incoming technician registration request.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email',
            'password' => 'required|string|min:8|confirmed',
            'phone' => 'required|string|max:20',
            'address' => 'required|string|max:500',
            'bio' => 'nullable|string|max:1000',
            'years_of_experience' => 'required|integer|min:0|max:70',
            'license_number' => 'nullable|string|max:100',
            'hourly_rate' => 'required|numeric|min:10|max:500',
            'skills' => 'required|array|min:1|max:4',
            'skills.*' => 'required|string|in:Plumbing,Appliance Repair,Electrical,Locksmith',
        ]);

        // Create the technician user
        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'phone' => $validated['phone'],
            'address' => $validated['address'],
            'bio' => $validated['bio'],
            'role' => 'technician',
            'years_of_experience' => $validated['years_of_experience'],
            'license_number' => $validated['license_number'],
            'hourly_rate' => $validated['hourly_rate'],
            'skills' => $validated['skills'], // Store as array, will be JSON in DB
        ]);

        event(new Registered($user));

        Auth::login($user);

        return redirect()->route('technician.dashboard')->with('success', 'Welcome aboard! 🎉 Your technician account has been created successfully.');
    }
}
