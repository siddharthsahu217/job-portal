<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Application;

class CandidateApplicationController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user(); // authenticated candidate

        $applications = Application::with('job')
            ->where('candidate_id', $user->id)
            ->latest()
            ->get();

        return response()->json($applications);
    }
}
