<?php

namespace App\Http\Controllers;

use App\Helpers\ResponseHandler;
use App\Enums\HttpStatusCode;
use App\Services\AuthService;
use App\Http\Requests\LoginRequest;
use App\Http\Requests\RegisterRequest;

class AuthController extends Controller
{
    public function __construct(private AuthService $authService)
    {
        $this->authService = $authService;
    }


    public function login(LoginRequest $request)
    {
        try {
            $result = $this->authService->login($request->validated());
            
            if (!$result) {
                return ResponseHandler::error('Identifiants invalides', HttpStatusCode::HTTP_UNAUTHORIZED);
            }

            return ResponseHandler::success('Connexion réussie', $result);
        } catch (\Exception $e) {
            return ResponseHandler::error('Erreur de connexion', HttpStatusCode::HTTP_INTERNAL_SERVER_ERROR, $e->getMessage());
        }
    }

    public function register(RegisterRequest $request)
    {
        try {
            $response = $this->authService->register($request->all());
            return ResponseHandler::success('Register successful', $response, HttpStatusCode::HTTP_CREATED);
        } catch (\Exception $e) {
            return ResponseHandler::error('Register failed', HttpStatusCode::HTTP_INTERNAL_SERVER_ERROR, $e->getMessage());
        }
    }
}
