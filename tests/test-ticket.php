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

$ticket1 = new Ticket(
    1,
    "Ordinateur ne démarre plus",
    "Ecran noir",
    "haute",
    "ouvert",
    $client
);

$ticket2 = new Ticket(
    2,
    "Impossible d'accéder à la messagerie",
    "Mot de passe refusé",
    "normale",
    "en_cours",
    $client
);

echo $ticket1->getTitle() . PHP_EOL;
echo $ticket2->getTitle() . PHP_EOL;



