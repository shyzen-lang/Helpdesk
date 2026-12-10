<?php

require_once __DIR__ . '/../autoload.php';

use App\Entities\Client;
use App\Entities\Technician;
use App\Entities\Ticket;
use App\Entities\Comment;

$client = new Client(
    1,
    "Brunet",
    "Thibault",
    "thibault.brunet@outlook.fr"
);

$technician = new Technician(
    2,
    "Dupont",
    "Tom",
    "tom.dupont@gmail.com",
    "Réseau"
);

$ticket = new Ticket(
    1,
    "Ordinateur ne démarre plus",
    "Ecran noir",
    "haute",
    "ouvert",
    $client
);

$ticket->assignTo($technician);

$comment1 = new Comment(
    1,
    "Le PC fait un bruit au démarrage",
    $client
);

$comment2 = new Comment(
    2,
    "Je passe vérifier demain matin",
    $technician
);

$ticket->addComment($comment1);
$ticket->addComment($comment2);

$ticket->display();
