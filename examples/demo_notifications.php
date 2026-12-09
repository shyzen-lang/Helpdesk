<?php

require_once __DIR__ . '/../src/Entities/Client.php';
require_once __DIR__ . '/../src/Entities/Technician.php';
require_once __DIR__ . '/../src/Entities/Ticket.php';
require_once __DIR__ . '/../src/Entities/Comment.php';
function displayNotification(
    NotifiableInterface $item
): void {
    echo $item->getNotificationMessage() . PHP_EOL;
}

$client = new Client(
    1,
    "Brunet",
    "Thibault",
    "thibault.brunet@outlook.fr"
);

$ticket = new Ticket(
    12,
    "Connexion impossible",
    "Le mot de passe est refusé",
    "haute",
    "ouvert",
    $client
);

$comment = new Comment(
    1,
    "Le problème a commencé ce matin.",
    $client
);

$ticket->addComment($comment);

$ticket2 = new Ticket(
    13,
    "Imprimante hors service",
    "Ne s'allume pas",
    "normale",
    "en_cours",
    $client
);

$comment2 = new Comment(
    2,
    "J'ai déjà débranché rebranché l'imprimante.",
    $client
);

$ticket2->addComment($comment2);

$items = [
    $ticket,
    $comment,
    $ticket2,
    $comment2
];

foreach ($items as $item) {
    displayNotification($item);
}