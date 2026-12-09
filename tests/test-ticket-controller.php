<?php

require_once __DIR__ . '/../src/Entities/Client.php';
require_once __DIR__ . '/../src/Repositories/InMemoryTicketRepository.php';
require_once __DIR__ . '/../src/Services/TicketService.php';
require_once __DIR__ . '/../src/Controllers/TicketController.php';

use App\Entities\Client;
use App\Repositories\InMemoryTicketRepository;
use App\Services\TicketService;
use App\Controllers\TicketController;

$user = new Client(
    1,
    "Brunet",
    "Thibault",
    "thibault.brunet@outlook.fr"
);

$service = new TicketService(new InMemoryTicketRepository());
$controller = new TicketController($service);

// Données de départ
$service->createTicket(
    'Ordinateur en panne',
    'Le poste ne demarre plus.',
    $user
);

$service->createTicket(
    'Connexion Wi-Fi impossible',
    'Le reseau n\'apparait pas.',
    $user
);

$result = $controller->index();
echo "Test 1: index() appelée" . PHP_EOL;


assert($result['success'] === true);
assert(count($result['data']) === 2);
echo "Test 2 : " . count($result['data']) . " tickets retournés" . PHP_EOL;

$result = $controller->show(1);
assert($result['success'] === true);
assert($result['data']->getId() === 1);
echo "Test 3 : ticket #1 -> " . $result['data']->getTitle() . PHP_EOL;

$result = $controller->show(99);
assert($result['success'] === false);
echo "Test 4 : " . $result['error'] . PHP_EOL;

$result = $controller->create(
    'Imprimante hors service',
    'Bourrage papier permanent.',
    $user
);
assert($result['success'] === true);
assert($result['data']->getStatus() === 'ouvert');
echo "Test 5: ticket #" . $result['data']->getId() . " créé" . PHP_EOL;

$result = $controller->close(1);
assert($result['success'] === true);
assert($result['data']->getStatus() === 'ferme');
echo "Test 6 : ticket #1 fermé" . PHP_EOL;

$result = $controller->create('', 'Description', $user);
assert($result['success'] === false);
echo "Test 7 : " . $result['error'] . PHP_EOL;

$result = $controller->close(1);
assert($result['success'] === false);
echo "Test 7: " . $result['error'] . PHP_EOL;
