<?php

namespace App\Http\Controllers\Api;

use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Models\AlumniProfile;
use App\Models\MahasiswaProfile;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class AuthApiController extends Controller
{
    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8'],
            'role' => ['required', Rule::in(['student', 'alumni', 'mahasiswa', 'admin'])],
        ]);

        $mappedRole = match ($validated['role']) {
            'student' => UserRole::Mahasiswa->value,
            'alumni' => UserRole::Alumni->value,
            default => $validated['role'],
        };

        $user = User::query()->create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => $mappedRole,
            'email_verified_at' => now(),
        ]);

        if ($user->isMahasiswa()) {
            MahasiswaProfile::query()->firstOrCreate(
                ['user_id' => $user->id],
                [
                    'study_program' => 'Informatika',
                    'semester' => '1',
                ]
            );
        }

        if ($user->isAlumni()) {
            AlumniProfile::query()->firstOrCreate(
                ['user_id' => $user->id],
                [
                    'bio' => 'Open to mentoring sessions.',
                ]
            );
        }

        $token = $user->createToken('frontend')->plainTextToken;

        return response()->json([
            'token' => $token,
            'user' => $user,
        ], 201);
    }

    public function login(Request $request)
    {
        $validated = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        $user = User::query()->where('email', $validated['email'])->first();

        if (! $user || ! Hash::check($validated['password'], $user->password)) {
            return response()->json([
                'message' => 'Email atau password salah.',
            ], 422);
        }

        $token = $user->createToken('frontend')->plainTextToken;

        return response()->json([
            'token' => $token,
            'user' => $user,
        ]);
    }

    public function me(Request $request)
    {
        return response()->json($request->user());
    }

    public function logout(Request $request)
    {
        $request->user()?->currentAccessToken()?->delete();

        return response()->json([
            'message' => 'Logged out.',
        ]);
    }
}
