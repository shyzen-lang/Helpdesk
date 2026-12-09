<?php

require_once __DIR__ . '/src/Entities/Client.php';
require_once __DIR__ . '/src/Entities/Ticket.php';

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
    "ouvert",
    $client
);

$ticket3 = new Ticket(
    3,
    "Problème d'imprimante",
    "L'imprimante ne marche plus",
    "critique",
    "ouvert",
    $client
);


echo "=== AVANT ===" . PHP_EOL;
$ticket1->display();
echo PHP_EOL;
$ticket2->display();
echo PHP_EOL;
$ticket3->display();


$ticket1->changePriority("normale");

$ticket2->changeTitle("Messagerie inaccessible");

$ticket3->close();


echo PHP_EOL . "=== APRES ===" . PHP_EOL;
$ticket1->display();
echo PHP_EOL;
$ticket2->display();
echo PHP_EOL;
$ticket3->display();