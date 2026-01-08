<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Job;
use Illuminate\Http\Request;

class JobController extends Controller
{
    /**
     * Public: list jobs
     */
    public function index()
    {
        return response()->json(
            Job::where('is_active', true)->latest()->get()
        );
    }

    /**
     * Public: show job
     */
    public function show(Job $job)
    {
        return response()->json($job);
    }

    /**
     * Employer: create job
     */
    public function store(Request $request)
    {
        $user = $request->user(); // authenticated employer

        $data = $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'required|string',
            'location'    => 'required|string|max:255',
            'job_type'    => 'required|in:full-time,part-time,contract',
            'salary_min'  => 'nullable|integer|min:0',
            'salary_max'  => 'nullable|integer|gte:salary_min',
            'skills'      => 'nullable|array',
            'skills.*'    => 'string',
        ]);

        $job = Job::create([
            'employer_id' => $user->id,   // ✅ FIXED
            'title'       => $data['title'],
            'description' => $data['description'],
            'location'    => $data['location'],
            'job_type'    => $data['job_type'],
            'salary_min'  => $data['salary_min'] ?? null,
            'salary_max'  => $data['salary_max'] ?? null,
            'skills'      => $data['skills'] ?? null,
            'is_active'   => true,
        ]);

        return response()->json($job, 201);
    }
}
