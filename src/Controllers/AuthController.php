<?php

namespace App\Controllers;

use App\Services\AuthService;
use InvalidArgumentException;

class AuthController
{
    public function __construct(
        private AuthService $authService
    ) {}

    public function login(array $data): array
    {
        try {
            $this->authService->login(
                $data['email'] ?? '',
                $data['password'] ?? ''
            );

            return ['success' => true];
        } catch (InvalidArgumentException $e) {
            return [
                'success' => false,
                'error' => $e->getMessage()
            ];
        }
    }

    public function logout(): void
    {
        $this->authService->logout();
    }
}