<?php

namespace App\Http\Controllers\V1\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\V1\Auth\LoginRequest;
use App\Models\V1\User;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class LoginController extends Controller
{
    /**
     * Handle an incoming authentication request.
     */
    public function store(LoginRequest $request)
    {
        $request->authenticate();

        $token = $request->user()->createToken("token");
        $refresh_token = Str::random(64);

        DB::table('refresh_tokens')->insert([
            'user_id' => $request->user()->id,
            'token' => hash('sha256', $refresh_token),
            'expires_at' => now()->addDays(30),
        ]);

        return response()->json([
            "access_token" => $token->plainTextToken,
            "refresh_token" => $refresh_token
        ]);
    }



    /**
     * Refresh an authenticated session.
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     * 
     */
    public function refresh(Request $request)
    {
        $refreshToken = DB::table('refresh_tokens')
            ->where('token', hash('sha256', $request->refresh_token))
            ->where('expires_at', '>', now())
            ->first();

        if (!$refreshToken) {
            return response()->json(['message' => 'Invalid refresh token'], 401);
        }

        // Delete the old refresh token
        DB::table('refresh_tokens')
            ->where('token', hash('sha256', $request->refresh_token))
            ->delete();

        // Generate a new access token and refresh token
        $user = User::find($refreshToken->user_id);
        $newAccessToken = $user->createToken('access')->plainTextToken;
        $newRefreshToken = Str::random(64);

        DB::table('refresh_tokens')->insert([
            'user_id' => $user->id,
            'token' => hash('sha256', $newRefreshToken),
            'expires_at' => now()->addDays(30),
        ]);

        return response()->json(['access_token' => $newAccessToken, 'refresh_token' => $newRefreshToken]);
    }




    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): Response
    {
        $user = $request->user();
        $user->currentAccessToken()->delete();

        return response()->noContent();
    }
}
