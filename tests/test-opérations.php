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

$ticket3 = new Ticket(
    3,
    "Problème d'imprimante",
    "L'imprimante ne marche plus",
    "haute",
    "ouvert",
    $client
);

$ticket3->display();
echo PHP_EOL;

$ticket3->changeTitle("Imprimante hors service");

$ticket3->changePriority("Moyenne");

$ticket3->close();

$ticket3->display();
