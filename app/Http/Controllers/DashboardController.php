<?php

namespace App\Http\Controllers;

use App\Models\ServiceRequest;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    /**
     * Show the customer dashboard.
     */
    public function index()
    {
        $user = Auth::user();

        // Get pending technician proposals (technician accepted but customer hasn't responded)
        $pendingProposals = ServiceRequest::where('user_id', $user->id)
            ->where('technician_status', 'accepted')
            ->where('status', 'pending') // Only show if request is still pending
            ->whereNotNull('technician_id')
            ->with('technician')
            ->orderBy('updated_at', 'desc')
            ->get();

        // Get active requests (in-progress)
        $activeRequests = ServiceRequest::where('user_id', $user->id)
            ->where('status', 'in-progress')
            ->with('technician')
            ->orderBy('created_at', 'desc')
            ->get();

        // Get completed requests
        $completedRequests = ServiceRequest::where('user_id', $user->id)
            ->where('status', 'completed')
            ->with('technician')
            ->orderBy('created_at', 'desc')
            ->get();

        return view('dashboard', [
            'pendingProposals' => $pendingProposals,
            'activeRequests' => $activeRequests,
            'completedRequests' => $completedRequests,
        ]);
    }
}
