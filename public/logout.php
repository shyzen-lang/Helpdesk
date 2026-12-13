<?php

require_once __DIR__ . '/../autoload.php';

use App\Controllers\AuthController;
use App\Repositories\UserRepository;
use App\Services\AuthService;

require_once __DIR__ . '/../config/session.php';

$controller = new AuthController(
    new AuthService(new UserRepository())
);

$controller->logout();

header('Location: login.php');
exit;