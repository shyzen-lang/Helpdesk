<?php

require_once __DIR__ . '/../autoload.php';
require_once __DIR__ . '/../config/auth.php';
require_once __DIR__ . '/../config/security.php';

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


function displayList(TicketController $controller): void
{
    foreach ($controller->index()['data'] as $ticket) {
        echo "#" . $ticket['id'] . " - " . e($ticket['title']) . " (" . $ticket['status'] . ")" . PHP_EOL;
    }
}

echo "<pre>";

// 1. Utilisateur demandeur : le premier utilisateur de la base
$userId = (int) Database::getConnection()
    ->query('SELECT id FROM users ORDER BY id LIMIT 1')
    ->fetchColumn();
echo "1. Utilisateur demandeur : #" . $userId . PHP_EOL;

// 2. Créer un premier ticket
$result = $controller->create([
    'title' => 'Écran noir au démarrage',
    'description' => 'Le poste reste sur un écran noir.',
    'priority' => 'haute',
    'user_id' => $userId
]);
$firstId = $result['data'];
echo "2. Ticket #" . $firstId . " créé" . PHP_EOL;

// 3. Créer un deuxième ticket
$result = $controller->create([
    'title' => 'Problème de messagerie',
    'description' => 'Impossible d\'envoyer des e-mails.',
    'priority' => 'normale',
    'user_id' => $userId
]);
echo "3. Ticket #" . $result['data'] . " créé" . PHP_EOL;

// 4. Afficher la liste des tickets
echo PHP_EOL . "4. Liste des tickets :" . PHP_EOL;
displayList($controller);

// 5. Consulter le premier ticket
$ticket = $controller->show($firstId)['data'];
echo PHP_EOL . "5. Détail : " . e($ticket['title']) . " - " . e($ticket['description'])
    . " (" . $ticket['priority'] . ", " . $ticket['status'] . ")" . PHP_EOL;

// 6. Fermer le premier ticket
$controller->changeStatus($firstId, 'ferme');
echo PHP_EOL . "6. Ticket #" . $firstId . " fermé" . PHP_EOL;

// 7. Afficher à nouveau la liste
echo PHP_EOL . "7. Liste des tickets :" . PHP_EOL;
displayList($controller);

// 8. Vérifier que le premier ticket est fermé
echo PHP_EOL . "8. Statut du ticket #" . $firstId . " : " . $controller->show($firstId)['data']['status'] . PHP_EOL;

// 9 et 10. Fermer une seconde fois : le service refuse
$result = $controller->changeStatus($firstId, 'ferme');
echo "9. Seconde fermeture demandée" . PHP_EOL;
echo "10. Opération refusée : " . e($result['error']) . PHP_EOL;

echo "</pre>";
