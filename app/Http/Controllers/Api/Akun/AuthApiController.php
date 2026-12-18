<?php
namespace App\Http\Controllers\Api\Akun;
use App\Http\Controllers\Controller;
use App\Http\Requests\Akun\LoginRequest;
use App\Http\Resources\UserResource;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
class AuthApiController extends Controller
{
    /** POST /api/v1/login : menukar email dan kata sandi dengan token Sanctum. */
    public function login(LoginRequest $request): JsonResponse
    {
        $user = User::where('email', $request->input('email'))->first();
        if (! $user || ! Hash::check($request->input('password'), $user->password)) {
            return response()->json(['message' => 'Email atau kata sandi salah.'], 401);
        }
        if (! $user->is_active) {
            return response()->json(['message' => 'Akun sedang dinonaktifkan.'], 403);
        }
        $token = $user->createToken($request->input('device_name', 'api'))->plainTextToken;
        return response()->json([
            'message' => 'Berhasil masuk.',
            'token' => $token,
            'token_type' => 'Bearer',
            'data' => new UserResource($user),
        ]);
    }
    /** GET /api/v1/me */
    public function me(Request $request): UserResource
    {
        return new UserResource($request->user());
    }
    /** POST /api/v1/logout */
    public function logout(Request $request): JsonResponse
    {
        $request->user()->currentAccessToken()?->delete();
        return response()->json(['message' => 'Token berhasil dicabut.']);
    }
}