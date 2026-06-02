<?php

namespace App\Http\Controllers;

use App\Models\ServiceRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ServiceRequestController extends Controller
{
    /**
     * Show the form for creating a new service request.
     */
    public function create()
    {
        return view('service-requests.create');
    }

    /**
     * Store a newly created service request in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'service_type' => 'required|string|in:plumbing,electrical,appliance,hvac,home-maintenance,locksmith',
            'location' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'description' => 'required|string|min:10',
            'scheduled_at' => 'required|date|after_or_equal:today',
            'base_cost' => 'required|numeric|min:0',
        ]);

        // Create the service request
        $serviceRequest = ServiceRequest::create([
            'user_id' => Auth::id(),
            'service_type' => $validated['service_type'],
            'description' => $validated['description'],
            'status' => 'pending',
            'cost' => $validated['base_cost'] + 25, // base cost + $25 dispatch fee
            'location' => $validated['location'],
            'phone' => $validated['phone'],
            'scheduled_at' => $validated['scheduled_at'],
        ]);

        return redirect()->route('dashboard')->with('success', 'Service request created successfully! 🎉 A technician will contact you soon.');
    }

    /**
     * Display the specified service request.
     */
    public function show(ServiceRequest $serviceRequest)
    {
        // Check authorization
        if ($serviceRequest->user_id !== Auth::id()) {
            abort(403, 'Unauthorized');
        }

        return view('service-requests.show', ['serviceRequest' => $serviceRequest]);
    }

    /**
     * Show the form for editing the specified service request.
     */
    public function edit(ServiceRequest $serviceRequest)
    {
        // Check authorization
        if ($serviceRequest->user_id !== Auth::id()) {
            abort(403, 'Unauthorized');
        }

        // Only pending requests can be edited
        if ($serviceRequest->status !== 'pending') {
            return back()->with('error', 'Only pending requests can be edited');
        }

        return view('service-requests.edit', ['serviceRequest' => $serviceRequest]);
    }

    /**
     * Update the specified service request in storage.
     */
    public function update(Request $request, ServiceRequest $serviceRequest)
    {
        // Check authorization
        if ($serviceRequest->user_id !== Auth::id()) {
            abort(403, 'Unauthorized');
        }

        // Only pending requests can be edited
        if ($serviceRequest->status !== 'pending') {
            return back()->with('error', 'Only pending requests can be edited');
        }

        $validated = $request->validate([
            'description' => 'required|string|min:10',
            'location' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'scheduled_at' => 'required|date|after_or_equal:today',
        ]);

        $serviceRequest->update($validated);

        return redirect()->route('dashboard')->with('success', 'Service request updated successfully!');
    }

    /**
     * Cancel the specified service request.
     */
    public function cancel(ServiceRequest $serviceRequest)
    {
        // Check authorization
        if ($serviceRequest->user_id !== Auth::id()) {
            abort(403, 'Unauthorized');
        }

        // Only pending or in-progress requests can be cancelled
        if (!in_array($serviceRequest->status, ['pending', 'in-progress'])) {
            return back()->with('error', 'Only pending or in-progress requests can be cancelled');
        }

        $serviceRequest->update(['status' => 'cancelled']);

        return back()->with('success', 'Service request cancelled');
    }
}
