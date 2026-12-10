<?php

require_once __DIR__ . '/../autoload.php';

use App\Database\Database;
use App\Repositories\TicketRepository;
use App\Entities\Client;
use App\Entities\Ticket;

$pdo = Database::getConnection();
$repository = new TicketRepository();

$email = 'test.' . time() . '@helpdesk.fr';

$statement = $pdo->prepare("
    INSERT INTO users (firstname, lastname, email, password, role)
    VALUES (:firstname, :lastname, :email, :password, 'user')
");
$statement->execute([
    'firstname' => 'Test',
    'lastname' => 'Utilisateur',
    'email' => $email,
    'password' => password_hash('test1234', PASSWORD_DEFAULT)
]);

$user = new Client(
    (int) $pdo->lastInsertId(),
    'Utilisateur',
    'Test',
    $email
);
echo "1. Utilisateur de test #" . $user->getId() . " créé" . PHP_EOL;

$ticket = new Ticket(
    null,
    'Imprimante hors service',
    'probleme papier permanent.',
    'normale',
    'ouvert',
    $user
);
$id = $repository->create($ticket);
echo "2. Ticket #" . $id . " créé" . PHP_EOL;

assert($repository->findById($id) !== null);
echo "3. Le ticket existe dans MySQL" . PHP_EOL;

$result = $repository->findById($id);
assert($result['title'] === 'Imprimante hors service');
echo "4. Ticket récupéré : " . $result['title'] . " (" . $result['priority'] . ")" . PHP_EOL;

$ticket->changeTitle('Imprimante du 2e étage hors service');
$ticket->changePriority('haute');
$repository->update($ticket);
echo "5. Titre et priorité modifiés" . PHP_EOL;

$result = $repository->findById($id);
assert($result['title'] === 'Imprimante du 2e étage hors service');
assert($result['priority'] === 'high');
echo "6. En base : " . $result['title'] . " (" . $result['priority'] . ")" . PHP_EOL;

assert($repository->delete($id) === true);
echo "7. Ticket #" . $id . " supprimé" . PHP_EOL;

assert($repository->findById($id) === null);
echo "8. Le ticket n'existe plus" . PHP_EOL;

assert($repository->findById(999999) === null);
echo "9. Identifiant inexistant : null" . PHP_EOL;

$statement = $pdo->prepare("DELETE FROM users WHERE id = :id");
$statement->execute(['id' => $user->getId()]);

echo PHP_EOL . "Tous les tests sont passés." . PHP_EOL;