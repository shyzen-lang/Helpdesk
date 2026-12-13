<?php

require_once __DIR__ . '/../autoload.php';

use App\Database\Database;
use App\Repositories\UserRepository;
use App\Services\AuthService;

ob_start();

const BASE_URL = 'http://localhost:8000';
const PASSWORD = 'MotDePasseTest123!';

$auth = new AuthService(new UserRepository());

$email = 'test.auth.' . time() . '@helpdesk.fr';
$userId = $auth->register('Test', 'Auth', $email, PASSWORD);

function check(bool $ok, string $label): void
{
    echo ($ok ? 'OK    ' : 'ECHEC ') . $label . PHP_EOL;
}

function request(string $method, string $path, array $data = [], string $cookie = ''): array
{
    $context = stream_context_create(['http' => [
        'method' => $method,
        'header' => "Content-Type: application/x-www-form-urlencoded\r\n"
            . ($cookie !== '' ? "Cookie: $cookie\r\n" : ''),
        'content' => http_build_query($data),
        'follow_location' => 0,
        'ignore_errors' => true,
    ]]);

    $body = @file_get_contents(BASE_URL . $path, false, $context);

    if ($body === false) {
        exit("Serveur injoignable : lance 'php -S localhost:8000 -t public'." . PHP_EOL);
    }

    $headers = function_exists('http_get_last_response_headers')
        ? http_get_last_response_headers()
        : $http_response_header;

    $result = ['status' => 0, 'location' => '', 'cookie' => '', 'body' => $body];

    foreach ($headers as $header) {
        if (preg_match('#^HTTP/\S+ (\d+)#', $header, $m)) {
            $result['status'] = (int) $m[1];
        } elseif (stripos($header, 'Location:') === 0) {
            $result['location'] = trim(substr($header, 9));
        } elseif (preg_match('/^Set-Cookie: (PHPSESSID=[^;]+)/i', $header, $m)) {
            $result['cookie'] = $m[1];
        }
    }

    return $result;
}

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

$login = request('POST', '/login.php', ['email' => $email, 'password' => PASSWORD]);
$cookie = $login['cookie'];
$response = request('GET', '/create-ticket.php', [], $cookie);
check($response['status'] === 200 && str_contains($response['body'], 'Connecté'), '5. Après connexion : page accessible');

request('GET', '/logout.php', [], $cookie);
$response = request('GET', '/create-ticket.php', [], $cookie);
check($response['status'] === 302 && str_contains($response['location'], 'login.php'), '6. Après déconnexion : redirection vers login.php');

$statement = Database::getConnection()->prepare('DELETE FROM users WHERE id = :id');
$statement->execute(['id' => $userId]);

ob_end_flush();