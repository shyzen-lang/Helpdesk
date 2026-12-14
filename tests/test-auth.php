<?php

require_once __DIR__ . '/../autoload.php';
require_once __DIR__ . '/http.php';

use App\Database\Database;
use App\Repositories\UserRepository;
use App\Services\AuthService;

ob_start();

const PASSWORD = 'MotDePasseTest123!';

$auth = new AuthService(new UserRepository());

$email = 'test.auth.' . time() . '@helpdesk.fr';
$userId = $auth->register('Test', 'Auth', $email, PASSWORD);

echo "--- Service d'authentification ---" . PHP_EOL;

check($auth->authenticate($email, PASSWORD) !== null, '1. Identifiants valides acceptés');

check($auth->authenticate('inconnu@helpdesk.fr', PASSWORD) === null, '2. E-mail inconnu refusé');

check($auth->authenticate($email, 'mauvais') === null, '3. Mauvais mot de passe refusé');

$auth->login($email, PASSWORD);
check(
    array_keys($_SESSION['user']) === ['id', 'firstname', 'lastname', 'email', 'role'],
    '7. Session : id, firstname, lastname, email, role'
);
check(!isset($_SESSION['user']['password']), '7. Session : aucun mot de passe stocké');
session_destroy();

echo PHP_EOL . "--- Pages (HTTP) ---" . PHP_EOL;

$response = request('GET', '/create-ticket.php');
check($response['status'] === 302 && str_contains($response['location'], 'login.php'), '4. Sans session : redirection vers login.php');

$cookie = login_as($email, PASSWORD);
$response = request('GET', '/create-ticket.php', [], $cookie);
check($response['status'] === 200 && str_contains($response['body'], 'Se déconnecter'), '5. Après connexion : page accessible');

request('POST', '/logout.php', ['csrf_token' => csrf_from($response['body'])], $cookie);
$response = request('GET', '/create-ticket.php', [], $cookie);
check($response['status'] === 302 && str_contains($response['location'], 'login.php'), '6. Après déconnexion : redirection vers login.php');

$statement = Database::getConnection()->prepare('DELETE FROM users WHERE id = :id');
$statement->execute(['id' => $userId]);

ob_end_flush();
