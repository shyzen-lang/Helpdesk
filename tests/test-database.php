<?php

require_once __DIR__ . '/../autoload.php';

use App\Database\Database;

ini_set('error_log', sys_get_temp_dir() . '/helpdesk-test.log');

function tryConnection(): string
{
    try {
        Database::getConnection();
        return 'OK';
    } catch (RuntimeException $e) {
        return $e->getMessage();
    }
}

putenv('DB_NAME=base_inexistante');
$message1 = tryConnection();
echo "Test 2 - Base incorrecte : " . $message1 . PHP_EOL;
putenv('DB_NAME');

putenv('DB_PASSWORD=mauvais_mot_de_passe');
$message2 = tryConnection();
echo "Test 3 - Mot de passe incorrect : " . $message2 . PHP_EOL;
putenv('DB_PASSWORD');

echo "Test 1 - Paramètres corrects : " . tryConnection() . PHP_EOL;

assert($message1 === 'Connexion a la base impossible.');
assert($message2 === 'Connexion a la base impossible.');
echo "Test 4 - Message neutre affiché à l'utilisateur" . PHP_EOL;

foreach ([$message1, $message2] as $message) {
    assert(!str_contains($message, getenv('DB_USER')));
    assert(!str_contains($message, getenv('DB_PASSWORD')));
    assert(!str_contains($message, 'SQLSTATE'));
}
echo "Test 5 - Aucun identifiant dans les messages" . PHP_EOL;