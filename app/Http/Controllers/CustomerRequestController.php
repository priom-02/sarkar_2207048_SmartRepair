<?php

namespace App\Http\Controllers;

use App\Models\ServiceRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CustomerRequestController extends Controller
{
    /**
     * Accept a technician's proposed rate.
     */
    public function acceptProposal(ServiceRequest $serviceRequest)
    {
        $user = Auth::user();

        // Verify ownership
        if ($serviceRequest->user_id !== $user->id) {
            abort(403, 'Unauthorized');
        }

        // Verify technician has proposed
        if ($serviceRequest->technician_status !== 'accepted' || !$serviceRequest->technician_id) {
            abort(400, 'No pending proposal to accept');
        }

        // Update the service request
        $serviceRequest->update([
            'status' => 'in-progress',
            'cost' => $serviceRequest->proposed_rate,
            'technician_status' => 'approved', // Mark as approved by customer
        ]);

        return back()->with('success', 'Great! You\'ve accepted the technician\'s proposal. They will contact you soon.');
    }

    /**
     * Reject a technician's proposed rate.
     */
    public function rejectProposal(ServiceRequest $serviceRequest)
    {
        $user = Auth::user();

        // Verify ownership
        if ($serviceRequest->user_id !== $user->id) {
            abort(403, 'Unauthorized');
        }

        // Verify technician has proposed
        if ($serviceRequest->technician_status !== 'accepted' || !$serviceRequest->technician_id) {
            abort(400, 'No pending proposal to reject');
        }

        // Reset the request for other technicians
        $serviceRequest->update([
            'technician_id' => null,
            'proposed_rate' => null,
            'technician_status' => 'pending',
        ]);

        return back()->with('success', 'Proposal rejected. The request is open to other technicians.');
    }
}
