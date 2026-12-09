<?php

require_once __DIR__ . '/../src/Entities/Client.php';
require_once __DIR__ . '/../src/Entities/Technician.php';
require_once __DIR__ . '/../src/Entities/Ticket.php';
require_once __DIR__ . '/../src/Entities/Comment.php';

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
    "tom.dupont@entreprise.fr"
);

$ticket = new Ticket(
    1,
    "Ordinateur ne démarre plus",
    "Ecran noir",
    "haute",
    "ouvert",
    $client
);

assert($ticket->getCreator() === $client);
echo "créateur correct" . PHP_EOL;

assert($ticket->getAssignedTechnician() === null);
echo "aucun technicien au départ" . PHP_EOL;

$ticket->assignTo($technician);
assert($ticket->getAssignedTechnician() === $technician);
echo "technicien correct" . PHP_EOL;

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
echo "deux commentaires ajoutés" . PHP_EOL;

assert(count($ticket->getComments()) === 2);
echo "2 commentaires" . PHP_EOL;

$comments = $ticket->getComments();
assert($comments[0] === $comment1);
assert($comments[1] === $comment2);
echo "commentaires corrects" . PHP_EOL;

