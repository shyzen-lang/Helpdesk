<?php

require_once __DIR__ . '/../src/Entities/Client.php';
require_once __DIR__ . '/../src/Entities/Technician.php';
require_once __DIR__ . '/../src/Entities/Ticket.php';
require_once __DIR__ . '/../src/Entities/Comment.php';

$ticket1 = new Ticket(
    1,
    "Ordinateur ne démarre plus",
    "Ecran noir",
    "Haute",
    "Ouvert"
);

$ticket2 = new Ticket(
    2,
    "Impossible d'accéder à la messagerie",
    "Mot de passe refusé",
    "Moyenne",
    "En cours"
);


echo $ticket1->title . PHP_EOL;
echo $ticket2->title . PHP_EOL;



