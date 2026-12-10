<?php

require_once __DIR__ . '/../autoload.php';

use App\Entities\Client;
use App\Repositories\InMemoryTicketRepository;
use App\Services\TicketService;
use App\Controllers\TicketController;

$repository = new InMemoryTicketRepository();
$service = new TicketService($repository);
$controller = new TicketController($service);
echo "Test 1 : repository, service et contrôleur instanciés" . PHP_EOL;

assert(class_exists('App\Entities\Ticket'));
assert(class_exists('App\Services\TicketService'));
assert(class_exists('App\Controllers\TicketController'));
echo "Test 2: classes chargées par l'autoloader" . PHP_EOL;

$user = new Client(
    1,
    "Brunet",
    "Thibault",
    "thibault.brunet@outlook.fr"
);

$result = $controller->create(
    'Écran noir au démarrage',
    'reste sur un écran noir.',
    $user
);
$id = $result['data']->getId();

assert($controller->show($id)['data']->getTitle() === 'Écran noir au démarrage');
assert(count($controller->index()['data']) === 1);
echo "Test 3 : ticket #" . $id . " créé et retrouvé" . PHP_EOL;

assert($controller->show($id)['data']->getStatus() === 'ouvert');
$controller->close($id);
assert($controller->show($id)['data']->getStatus() === 'ferme');
echo "Test 4 : statut passé de ouvert à ferme" . PHP_EOL;


$result = $controller->close($id);
assert($result['success'] === false);
echo "Test 5 : " . $result['error'] . PHP_EOL;

$result = $controller->show(99);
assert($result['success'] === false);
echo "Test 5 : " . $result['error'] . PHP_EOL;

$reflection = new ReflectionClass(TicketController::class);

foreach ($reflection->getProperties() as $property) {
    assert($property->getType()->getName() === TicketService::class);
}
echo "Test 6: le contrôleur ne dépend que du service" . PHP_EOL;
