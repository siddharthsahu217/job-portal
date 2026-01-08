<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Models\Job;
use Illuminate\Http\Request;

class ApplicationController extends Controller
{
    /**
     * Candidate applies to a job
     * POST /api/jobs/{job}/apply
     */
    public function apply(Request $request, Job $job)
    {
        $user = $request->user();

        if (!$user) {
            return response()->json(['message' => 'Unauthenticated'], 401);
        }

        // Validate optional fields
        $data = $request->validate([
            'cover_letter' => 'nullable|string',
            'resume_url'   => 'nullable|string',
        ]);

        // Prevent duplicate application
        $alreadyApplied = Application::where('job_id', $job->id)
            ->where('candidate_id', $user->id)
            ->exists();

        if ($alreadyApplied) {
            return response()->json([
                'message' => 'You have already applied for this job'
            ], 409);
        }

        $application = Application::create([
            'job_id'       => $job->id,
            'candidate_id' => $user->id,
            'status'       => 'applied',
            'cover_letter' => $data['cover_letter'] ?? null,
            'resume_url'   => $data['resume_url'] ?? null,
        ]);

        return response()->json($application, 201);
    }

    /**
     * Employer views applications for a job
     * GET /api/jobs/{job}/applications
     */
    public function index(Request $request, Job $job)
    {
        $user = $request->user();

        // Employer ownership check
        if ($job->employer_id !== $user->id) {
            return response()->json([
                'message' => 'Forbidden: you do not own this job'
            ], 403);
        }

        $applications = $job->applications()
            ->with([
                'candidate:id,name,email'
            ])
            ->latest()
            ->get();

        return response()->json($applications);
    }

    /**
     * Employer updates application status
     * PATCH /api/applications/{application}/status
     */
    public function updateStatus(Request $request, Application $application)
    {
        $user = $request->user();

        // Ensure employer owns the job of this application
        if ($application->job->employer_id !== $user->id) {
            return response()->json([
                'message' => 'Forbidden: you do not own this application'
            ], 403);
        }

        $data = $request->validate([
            'status' => 'required|in:shortlisted,rejected,hired'
        ]);

        $application->update([
            'status' => $data['status']
        ]);

        return response()->json([
            'message'     => 'Application status updated',
            'application' => $application->fresh()
        ]);
    }
}
