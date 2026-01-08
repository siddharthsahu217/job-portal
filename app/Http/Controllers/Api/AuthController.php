<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Candidate;
use App\Models\Employer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;


class AuthController extends Controller
{
    /**
     * EMAIL/PASSWORD REGISTER
     */
    public function register(Request $request)
    {
        $data = $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email',
            'password' => 'required|min:6|confirmed',
        ]);

        $user = User::create([
            'name'     => $data['name'],
            'email'    => $data['email'],
            'password' => Hash::make($data['password']),
        ]);

        $token = $user->createToken('api')->plainTextToken;

        return response()->json([
            'token' => $token,
            'user'  => $user,
        ], 201);
    }

    /**
     * EMAIL/PASSWORD LOGIN
     */
    public function login(Request $request)
    {
        $data = $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ]);

        $user = User::where('email', $data['email'])->first();

        if (! $user || ! Hash::check($data['password'], $user->password)) {
            return response()->json([
                'message' => 'Invalid credentials',
            ], 401);
        }

        $token = $user->createToken('api')->plainTextToken;

        return response()->json([
            'token' => $token,
            'user'  => $user,
        ]);
    }

    /**
     * CURRENT AUTHENTICATED USER
     */
    public function me(Request $request)
    {
        return response()->json($request->user());
    }

    /**
     * LOGOUT (REVOKE CURRENT TOKEN)
     */
    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'message' => 'Logged out successfully',
        ]);
    }

    /**
     * GOOGLE LOGIN (FUTURE – KEEP SAFE)
     * Client ID not configured yet
     */
    public function google(Request $request)
    {
        return response()->json([
            'message' => 'Google auth not configured yet',
        ], 501);
    }

    /**
     * ROLE SELECTION (EXISTING FLOW)
     */

public function selectRole(Request $request)
{
    $request->validate([
        'role' => 'required|in:candidate,employer',
    ]);

    $user = $request->user();

    // Prevent role change
    if ($user->role) {
        return response()->json([
            'message' => 'Role already selected'
        ], 400);
    }

    // Save role
    $user->role = $request->role;
    $user->save();

    // Create role profile (ONE TIME)
    if ($request->role === 'candidate') {
        Candidate::firstOrCreate([
            'user_id' => $user->id,
        ]);
    }

    if ($request->role === 'employer') {
        Employer::firstOrCreate([
            'user_id' => $user->id,
            'company_name' => $user->name, // temp default
            'company_email' => $user->email,
        ]);
    }

    return response()->json([
        'message' => 'Role selected successfully',
        'user' => $user,
    ]);
}


}
