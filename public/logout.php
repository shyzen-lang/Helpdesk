<?php

require_once __DIR__ . '/../autoload.php';
require_once __DIR__ . '/../config/security.php';

use App\Controllers\AuthController;
use App\Repositories\UserRepository;
use App\Services\AuthService;

allow_methods(['POST']);
csrf_check();

$controller = new AuthController(
    new AuthService(new UserRepository())
);

$controller->logout();

header('Location: /login.php');
exit;
