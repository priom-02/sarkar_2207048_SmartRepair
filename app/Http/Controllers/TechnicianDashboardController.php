<?php

namespace App\Http\Controllers;

use App\Models\ServiceRequest;
use Illuminate\Support\Facades\Auth;

class TechnicianDashboardController extends Controller
{
    /**
     * Show the technician dashboard.
     */
    public function index()
    {
        $user = Auth::user();

        // Ensure user is a technician
        if ($user->role !== 'technician') {
            return redirect()->route('dashboard')->with('error', 'Access denied. Technician account required.');
        }

        // Get all service requests for technician's skills
        $availableRequests = ServiceRequest::whereIn('service_type', $this->mapSkillsToServiceTypes($user->skills ?? []))
            ->where('status', 'pending')
            ->where('technician_status', 'pending') // Not yet assigned to anyone
            ->orderBy('created_at', 'desc')
            ->get();

        // Get pending responses (technician accepted, waiting for customer)
        $pendingResponses = ServiceRequest::where('technician_id', $user->id)
            ->where('technician_status', 'accepted')
            ->where('status', 'pending')
            ->orderBy('updated_at', 'desc')
            ->get();

        // Get active jobs (in-progress)
        $activeJobs = ServiceRequest::where('technician_id', $user->id)
            ->where('status', 'in-progress')
            ->where('technician_status', 'approved')
            ->orderBy('created_at', 'desc')
            ->get();

        // Get completed jobs
        $completedJobs = ServiceRequest::where('technician_id', $user->id)
            ->where('status', 'completed')
            ->orderBy('created_at', 'desc')
            ->get();

        // Calculate statistics
        $activeJobsCount = $activeJobs->count();
        $completedJobsCount = $completedJobs->count();
        $totalEarnings = $completedJobs->sum('cost');

        return view('technician.dashboard', [
            'availableRequests' => $availableRequests,
            'pendingResponses' => $pendingResponses,
            'activeJobs' => $activeJobs,
            'completedJobs' => $completedJobs,
            'activeJobsCount' => $activeJobsCount,
            'completedJobsCount' => $completedJobsCount,
            'totalEarnings' => $totalEarnings,
            'skills' => $user->skills ?? [],
        ]);
    }

    /**
     * Map skill names to service types.
     */
    private function mapSkillsToServiceTypes($skills)
    {
        $mapping = [
            'Plumbing' => 'plumbing',
            'Appliance Repair' => 'appliance',
            'Electrical' => 'electrical',
            'Locksmith' => 'locksmith',
        ];

        $serviceTypes = [];
        foreach ($skills as $skill) {
            if (isset($mapping[$skill])) {
                $serviceTypes[] = $mapping[$skill];
            }
        }

        return $serviceTypes;
    }
}
