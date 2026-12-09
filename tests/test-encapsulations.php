<?php

require_once __DIR__ . '/../src/Entities/Client.php';
require_once __DIR__ . '/../src/Entities/Technician.php';
require_once __DIR__ . '/../src/Entities/Ticket.php';
require_once __DIR__ . '/../src/Entities/Comment.php';

$ticket = new Ticket(
    1,
    "Ordinateur ne démarre plus",
    "Ecran noir",
    "haute",
    "ouvert"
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
