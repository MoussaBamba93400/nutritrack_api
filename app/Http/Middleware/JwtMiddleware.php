<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Tymon\JWTAuth\Facades\JWTAuth;
use Tymon\JWTAuth\Exceptions\TokenExpiredException;
use Tymon\JWTAuth\Exceptions\TokenInvalidException;
use Tymon\JWTAuth\Exceptions\JWTException;

class JwtMiddleware
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        try {
            $user = JWTAuth::parseToken()->authenticate();
            
            if (!$user) {
                return response()->json([
                    'message' => 'Utilisateur non trouvé'
                ], 401);
            }
            
        } catch (TokenExpiredException $e) {
            return response()->json([
                'message' => 'Token expiré',
                'error' => 'token_expired'
            ], 401);
            
        } catch (TokenInvalidException $e) {
            return response()->json([
                'message' => 'Token invalide',
                'error' => 'token_invalid'
            ], 401);
            
        } catch (JWTException $e) {
            return response()->json([
                'message' => 'Token absent',
                'error' => 'token_absent'
            ], 401);
        }

        return $next($request);
    }
}
