<?php

require_once __DIR__ . '/../autoload.php';

use App\Entities\Client;
use App\Repositories\InMemoryTicketRepository;
use App\Services\TicketService;
use App\Controllers\TicketController;

$repository = new InMemoryTicketRepository();
$service = new TicketService($repository);
$controller = new TicketController($service);

function displayList(TicketController $controller): void
{
    foreach ($controller->index()['data'] as $ticket) {
        echo "#" . $ticket->getId() . " - " . $ticket->getTitle() . " (" . $ticket->getStatus() . ")" . PHP_EOL;
    }
}

$user = new Client(
    1,
    "Brunet",
    "Thibault",
    "thibault.brunet@outlook.fr"
);
echo "1. Utilisateur créé : " . $user->getDisplayName() . PHP_EOL;

$result = $controller->create(
    'Écran noir au démarrage',
    'Le poste reste sur un écran noir.',
    $user
);
$firstId = $result['data']->getId();
echo "Ticket #" . $firstId . " créé" . PHP_EOL;

$result = $controller->create(
    'Problème de messagerie',
    'Impossible d\'envoyer des e-mails.',
    $user
);
echo "Ticket #" . $result['data']->getId() . " créé" . PHP_EOL;

echo PHP_EOL . "Liste des tickets :" . PHP_EOL;
displayList($controller);

echo PHP_EOL . "Détail du premier ticket :" . PHP_EOL;
$controller->show($firstId)['data']->display();

$controller->close($firstId);
echo PHP_EOL . "Ticket #" . $firstId . " fermé" . PHP_EOL;

echo PHP_EOL . "Liste des tickets :" . PHP_EOL;
displayList($controller);

$status = $controller->show($firstId)['data']->getStatus();
echo PHP_EOL . "Etat du ticket #" . $firstId . " : " . $status . PHP_EOL;

$result = $controller->close($firstId);
echo "Seconde fermeture demandée" . PHP_EOL;

if ($result['success'] === false) {
    echo "Opération refusée : " . $result['error'] . PHP_EOL;
}