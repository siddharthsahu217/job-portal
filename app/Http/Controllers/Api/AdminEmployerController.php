<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Employer;
use Illuminate\Http\Request;

class AdminEmployerController extends Controller
{
    // List all employers
    public function index()
    {
        return Employer::with('user:id,name,email')->get();
    }

    // Verify or reject employer
    public function updateStatus(Request $request, Employer $employer)
    {
        $request->validate([
            'is_verified' => 'required|boolean'
        ]);

        $employer->update([
            'is_verified' => $request->is_verified
        ]);

        return response()->json([
            'message' => $request->is_verified
                ? 'Employer verified'
                : 'Employer rejected',
            'employer' => $employer
        ]);
    }
}
