<?php

require_once __DIR__ . '/../autoload.php';
require_once __DIR__ . '/../config/auth.php';

use App\Database\Database;
use App\Controllers\TicketController;
use App\Repositories\TicketRepository;
use App\Repositories\UserRepository;
use App\Services\TicketService;

$controller = new TicketController(
    new TicketService(
        new TicketRepository(),
        new UserRepository()
    )
);

function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

function displayList(TicketController $controller): void
{
    foreach ($controller->index()['data'] as $ticket) {
        echo "#" . $ticket['id'] . " - " . e($ticket['title']) . " (" . $ticket['status'] . ")" . PHP_EOL;
    }
}

echo "<pre>";

$userId = (int) Database::getConnection()
    ->query('SELECT id FROM users ORDER BY id LIMIT 1')
    ->fetchColumn();
echo "1. Utilisateur demandeur : #" . $userId . PHP_EOL;

$result = $controller->create([
    'title' => 'Écran noir au démarrage',
    'description' => 'Le poste reste sur un écran noir.',
    'priority' => 'haute',
    'user_id' => $userId
]);
$firstId = $result['data'];
echo "2. Ticket #" . $firstId . " créé" . PHP_EOL;

$result = $controller->create([
    'title' => 'Problème de messagerie',
    'description' => 'Impossible d\'envoyer des e-mails.',
    'priority' => 'normale',
    'user_id' => $userId
]);
echo "3. Ticket #" . $result['data'] . " créé" . PHP_EOL;

echo PHP_EOL . "4. Liste des tickets :" . PHP_EOL;
displayList($controller);

$ticket = $controller->show($firstId)['data'];
echo PHP_EOL . "5. Détail : " . e($ticket['title']) . " - " . e($ticket['description'])
    . " (" . $ticket['priority'] . ", " . $ticket['status'] . ")" . PHP_EOL;

$controller->changeStatus($firstId, 'ferme');
echo PHP_EOL . "6. Ticket #" . $firstId . " fermé" . PHP_EOL;


echo PHP_EOL . "7. Liste des tickets :" . PHP_EOL;
displayList($controller);


echo PHP_EOL . "8. Statut du ticket #" . $firstId . " : " . $controller->show($firstId)['data']['status'] . PHP_EOL;

$result = $controller->changeStatus($firstId, 'ferme');
echo "9. Seconde fermeture demandée" . PHP_EOL;
echo "10. Opération refusée : " . e($result['error']) . PHP_EOL;

echo "</pre>";