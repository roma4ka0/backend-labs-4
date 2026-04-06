<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Laravel\Socialite\Facades\Socialite;
use Symfony\Component\HttpFoundation\Response;

class KeycloakAuth
{
    public function handle(Request $request, Closure $next): Response
    {
        
        $token = $request->bearerToken();

        if (!$token) {
            return response()->json(['message' => 'Token not provided'], 401);
        }

        try {
          
            $user = Socialite::driver('keycloak')->userFromToken($token);

            if ($user) {
                
                $request->attributes->add(['keycloak_user' => $user]);
                return $next($request);
            }
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Unauthorized: Invalid or expired token',
                'debug' => $e->getMessage()
            ], 401);
        }

        return response()->json(['message' => 'Forbidden'], 403);
    }
}