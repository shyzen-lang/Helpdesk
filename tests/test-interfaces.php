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

assert(
    $ticket instanceof NotifiableInterface
);
echo "Test 1 : Ticket implémente NotifiableInterface" . PHP_EOL;

assert(
    $comment instanceof NotifiableInterface
);
echo "Test 2 : Comment implémente NotifiableInterface" . PHP_EOL;

assert($ticket->getNotificationMessage() !== '');
assert($comment->getNotificationMessage() !== '');
echo "Test 3 : les deux classes retournent un message" . PHP_EOL;

echo PHP_EOL . "Test 4 : ";
displayNotification($ticket);

echo "Test 5 : ";
displayNotification($comment);

$ticket2 = new Ticket(
    13,
    "Imprimante hors service",
    "L'imprimante ne démarre plus",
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

echo PHP_EOL . "Test 6 : collection de " . count($items) . " objets" . PHP_EOL;

foreach ($items as $item) {
    displayNotification($item);
}
