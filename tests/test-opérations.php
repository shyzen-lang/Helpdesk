<?php

require_once __DIR__ . '/../src/Entities/Client.php';
require_once __DIR__ . '/../src/Entities/Technician.php';
require_once __DIR__ . '/../src/Entities/Ticket.php';
require_once __DIR__ . '/../src/Entities/Comment.php';

$ticket3 = new Ticket(
    3,
    "Problème d'imprimante",
    "L'imprimante de marche plus",
    "Haute",
    "Ouvert"
);

$ticket3->display();
echo PHP_EOL;

$ticket3->changeTitle("Imprimante hors service");

$ticket3->changePriority("Moyenne");

$ticket3->close();

$ticket3->display();
