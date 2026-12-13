<?php

namespace App\Services;

use App\Repositories\UserRepository;
use InvalidArgumentException;

class AuthService
{
    public function __construct(
        private UserRepository $users
    ) {}

    public function authenticate(
        string $email,
        string $password
    ): ?array {
        $user = $this->users->findByEmail($email);

        if ($user === null) {
            return null;
        }

        if (!password_verify(
            $password,
            $user['password']
        )) {
            return null;
        }

        return $user;
    }

    public function login(string $email, string $password): void
    {
        $user = $this->authenticate(trim($email), $password);

        if ($user === null) {
            throw new InvalidArgumentException(
                'Identifiants incorrects.'
            );
        }

        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        session_regenerate_id(true);

        $_SESSION['user'] = [
            'id' => (int) $user['id'],
            'firstname' => $user['firstname'],
            'lastname' => $user['lastname'],
            'email' => $user['email'],
            'role' => $user['role']
        ];
    }

    public function register(string $firstname, string $lastname, string $email, string $password): int
    {
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            throw new InvalidArgumentException(
                'Adresse e-mail invalide.'
            );
        }

        if (strlen($password) < 8) {
            throw new InvalidArgumentException(
                'Le mot de passe doit contenir au moins 8 caracteres.'
            );
        }

        if ($this->users->findByEmail($email) !== null) {
            throw new InvalidArgumentException(
                'Cette adresse e-mail est deja utilisee.'
            );
        }

        return $this->users->create(
            $firstname,
            $lastname,
            $email,
            password_hash($password, PASSWORD_DEFAULT)
        );
    }

    public function logout(): void
    {
        $_SESSION = [];

        $params = session_get_cookie_params();

        setcookie(
            session_name(),
            '',
            time() - 3600,
            $params['path'],
            $params['domain'],
            $params['secure'],
            $params['httponly']
        );

        session_destroy();
    }

    public function isLoggedIn(): bool
    {
        return isset($_SESSION['user']);
    }

    public function getUserId(): ?int
    {
        return $_SESSION['user']['id'] ?? null;
    }

    public function getUserName(): ?string
    {
        if (!$this->isLoggedIn()) {
            return null;
        }

        return $_SESSION['user']['firstname'] . ' ' . $_SESSION['user']['lastname'];
    }
}
