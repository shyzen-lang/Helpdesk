<?php

require_once __DIR__ . '/../src/Entities/Client.php';
require_once __DIR__ . '/../src/Repositories/InMemoryTicketRepository.php';
require_once __DIR__ . '/../src/Services/TicketServices.php';

use App\Entities\Client;
use App\Repositories\InMemoryTicketRepository;
use App\Services\TicketService;

$user = new Client(
    1,
    "Brunet",
    "Thibault",
    "thibault.brunet@outlook.fr"
);

$repository = new InMemoryTicketRepository();
$ticketService = new TicketService($repository);

$ticket = $ticketService->createTicket(
    'Ordinateur en panne',
    'Le poste ne demarre plus.',
    $user
);
echo "Test 1: ticket #" . $ticket->getId() . " créé" . PHP_EOL;

assert($repository->findById($ticket->getId()) === $ticket);
echo "Test 2 : ticket enregistré dans le repository" . PHP_EOL;

$refused = false;

try {
    $ticketService->createTicket(
        '',
        'Description valide',
        $user
    );
} catch (InvalidArgumentException $e) {
    $refused = true;
    echo "Test 3 : " . $e->getMessage() . PHP_EOL;
}

assert($refused === true);
assert(count($ticketService->getAllTickets()) === 1);
echo "Test 4 : la création a été refusée" . PHP_EOL;

$ticketService->closeTicket($ticket->getId());
assert($ticket->getStatus() === 'ferme');
echo "Test 5 : ticket fermé" . PHP_EOL;
echo "Test 6 : statut = " . $ticket->getStatus() . PHP_EOL;

$refused = false;

try {
    $ticketService->closeTicket($ticket->getId());
} catch (InvalidArgumentException $e) {
    $refused = true;
    echo "Test 7 : " . $e->getMessage() . PHP_EOL;
}

assert($refused === true);
echo "Test 8 : la seconde fermeture a été refusée" . PHP_EOL;

$message = '';

try {
    $ticketService->getTicket(99);
} catch (InvalidArgumentException $e) {
    $message = $e->getMessage();
    echo "Test 9: ticket 99 consulté" . PHP_EOL;
}

assert($message === 'Le ticket #99 est introuvable.');
echo "Test 10 : erreur signalée -> " . $message . PHP_EOL;
