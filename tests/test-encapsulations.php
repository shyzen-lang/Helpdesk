<?php

require_once __DIR__ . '/../autoload.php';

use App\Entities\Client;
use App\Entities\Ticket;

$client = new Client(
    1,
    "Brunet",
    "Thibault",
    "thibault.brunet@outlook.fr"
);

$ticket = new Ticket(
    1,
    "Ordinateur ne démarre plus",
    "Ecran noir",
    "haute",
    "ouvert",
    $client
);

echo $ticket->getTitle() . PHP_EOL;

$ticket->changeTitle("PC hors service");
echo $ticket->getTitle() . PHP_EOL;

try {
    $ticket->changeTitle("");
} catch (InvalidArgumentException $e) {
    echo $e->getMessage() . PHP_EOL;
}

try {
    $ticket->changePriority("urgente++");
} catch (InvalidArgumentException $e) {
    echo $e->getMessage() . PHP_EOL;
}

$ticket->changePriority("critique");
echo $ticket->getPriority() . PHP_EOL;

try {
    $ticket->title = "Test";
} catch (Error $e) {
    echo $e->getMessage() . PHP_EOL;
}