<?php

require_once __DIR__ . '/../src/Entities/Client.php';
require_once __DIR__ . '/../src/Entities/Ticket.php';
require_once __DIR__ . '/../src/Repositories/TicketRepositoryInterface.php';
require_once __DIR__ . '/../src/Repositories/InMemoryTicketRepository.php';

use App\Entities\Client;
use App\Entities\Ticket;
use App\Repositories\InMemoryTicketRepository;

$client = new Client(
    1,
    "Brunet",
    "Thibault",
    "thibault.brunet@outlook.fr"
);

$repository = new InMemoryTicketRepository();

$ticket1 = new Ticket(
    1,
    "Ordinateur ne démarre plus",
    "Ecran noir",
    "haute",
    "ouvert",
    $client
);

$repository->save($ticket1);
echo "Test 1 : ticket 1 enregistré" . PHP_EOL;

assert($repository->findById(1) === $ticket1);
echo "Test 2 : ticket 1 trouvé (" . $repository->findById(1)->getTitle() . ")" . PHP_EOL;

$repository->save(new Ticket(
    2,
    "Connexion Wi-Fi impossible",
    "Le réseau n'apparaît pas",
    "normale",
    "ouvert",
    $client
));

$repository->save(new Ticket(
    3,
    "Imprimante hors service",
    "Probleme papier",
    "basse",
    "ouvert",
    $client
));
echo "Test 3: tickets 2 et 3 enregistrés" . PHP_EOL;

// 4. findAll() retourne trois éléments
assert(count($repository->findAll()) === 3);
echo "Test 4 : " . count($repository->findAll()) . " tickets dans le repository" . PHP_EOL;

assert($repository->findById(99) === null);
echo "Test 5 : le ticket 99 n'existe pas (null)" . PHP_EOL;

assert($repository->delete(2) === true);
echo "Test 6 : ticket 2 supprimé" . PHP_EOL;

assert($repository->findById(2) === null);
assert(count($repository->findAll()) === 2);
echo "Test 7 : il reste " . count($repository->findAll()) . " tickets" . PHP_EOL;

assert($repository->delete(99) === false);
echo "Test 8 : suppression du ticket 99 refusée (false)" . PHP_EOL;
