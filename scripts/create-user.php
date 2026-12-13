<?php

require_once __DIR__ . '/../autoload.php';

use App\Repositories\UserRepository;
use App\Services\AuthService;

if ($argc !== 5) {
    echo "Usage : php scripts/create-user.php Prenom Nom email motdepasse" . PHP_EOL;
    exit(1);
}

$auth = new AuthService(new UserRepository());

try {
    $id = $auth->register($argv[1], $argv[2], $argv[3], $argv[4]);
    echo "Utilisateur #" . $id . " créé." . PHP_EOL;
} catch (InvalidArgumentException $e) {
    echo "Erreur : " . $e->getMessage() . PHP_EOL;
    exit(1);
}