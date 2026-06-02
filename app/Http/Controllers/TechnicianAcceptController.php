<?php

namespace App\Http\Controllers;

use App\Models\ServiceRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TechnicianAcceptController extends Controller
{
    /**
     * Show the form to accept a service request with rate modification.
     */
    public function create(ServiceRequest $serviceRequest)
    {
        $user = Auth::user();

        // Verify user is technician
        if ($user->role !== 'technician') {
            abort(403, 'Only technicians can accept requests');
        }

        // Verify request is still pending
        if ($serviceRequest->status !== 'pending' || $serviceRequest->technician_status !== 'pending') {
            abort(400, 'This request is no longer available');
        }

        return view('technician.accept-request', [
            'serviceRequest' => $serviceRequest,
            'baseRate' => $serviceRequest->cost,
        ]);
    }

    /**
     * Store the acceptance with proposed rate.
     */
    public function store(Request $request, ServiceRequest $serviceRequest)
    {
        $user = Auth::user();

        // Verify user is technician
        if ($user->role !== 'technician') {
            abort(403, 'Only technicians can accept requests');
        }

        // Verify request is still pending
        if ($serviceRequest->status !== 'pending' || $serviceRequest->technician_status !== 'pending') {
            abort(400, 'This request is no longer available');
        }

        // Validate the proposed rate
        $validated = $request->validate([
            'proposed_rate' => 'required|numeric|min:' . $serviceRequest->cost,
        ]);

        // Update the service request
        $serviceRequest->update([
            'technician_id' => $user->id,
            'proposed_rate' => $validated['proposed_rate'],
            'technician_status' => 'accepted', // Technician has proposed
        ]);

        return redirect()->route('technician.dashboard')->with('success', 'Service request accepted! Waiting for customer confirmation.');
    }

    /**
     * Reject a service request.
     */
    public function reject(ServiceRequest $serviceRequest)
    {
        $user = Auth::user();

        // Verify user is technician assigned to this request
        if ($user->role !== 'technician' || $serviceRequest->technician_id !== $user->id) {
            abort(403, 'Unauthorized');
        }

        // Reset the request
        $serviceRequest->update([
            'technician_id' => null,
            'proposed_rate' => null,
            'technician_status' => 'pending',
        ]);

        return back()->with('success', 'Request cancelled');
    }
}
