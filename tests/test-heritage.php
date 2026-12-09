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
    "tom.dupont@gmail.com",
    "Réseau"
);


echo "Client : " . $client->getId() . " - " . $client->getName() . " - " . $client->getEmail() . PHP_EOL;
echo "Technicien : " . $technician->getId() . " - " . $technician->getName() . " - " . $technician->getEmail() . PHP_EOL;

assert($client->getName() === "Thibault Brunet");
assert($technician->getName() === "Tom Dupont");

echo "Rôle du client : " . $client->getRole() . PHP_EOL;
echo "Rôle du technicien : " . $technician->getRole() . PHP_EOL;
echo "Spécialité du technicien : " . $technician->getSpeciality() . PHP_EOL;

assert($client->getRole() === "Client");
assert($technician->getRole() === "Technicien");
assert($technician->getSpeciality() === "Réseau");

echo $client->getDisplayName() . PHP_EOL;
echo $technician->getDisplayName() . PHP_EOL;

assert($client instanceof User);
assert($technician instanceof User);