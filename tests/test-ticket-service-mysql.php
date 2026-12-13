<?php

require_once __DIR__ . '/../autoload.php';

use App\Database\Database;
use App\Controllers\TicketController;
use App\Repositories\TicketRepository;
use App\Repositories\UserRepository;
use App\Services\TicketService;

$controller = new TicketController(
    new TicketService(
        new TicketRepository(),
        new UserRepository()
    )
);

$userId = (int) Database::getConnection()
    ->query('SELECT id FROM users ORDER BY id LIMIT 1')
    ->fetchColumn();

$result = $controller->create([
    'title' => 'Écran noir au démarrage',
    'description' => 'Le poste reste sur un écran noir.',
    'priority' => 'haute',
    'user_id' => $userId
]);
assert($result['success'] === true);
$id = $result['data'];
echo "1. Titre valide : ticket #" . $id . " créé" . PHP_EOL;

$result = $controller->create([
    'title' => '   ',
    'description' => 'Description suffisante.',
    'priority' => 'normale',
    'user_id' => $userId
]);
assert($result['success'] === false);
echo "2. Titre vide : " . $result['error'] . PHP_EOL;

$result = $controller->create([
    'title' => 'Wi-Fi',
    'description' => 'Panne',
    'priority' => 'normale',
    'user_id' => $userId
]);
assert($result['success'] === false);
echo "3. Description courte : " . $result['error'] . PHP_EOL;

$result = $controller->create([
    'title' => 'Imprimante',
    'description' => 'Bourrage papier permanent.',
    'priority' => 'urgentissime',
    'user_id' => $userId
]);
assert($result['success'] === false);
echo "4. Priorité inconnue : " . $result['error'] . PHP_EOL;

$result = $controller->show($id);
assert($result['success'] === true);
assert($result['data']['status'] === 'open');
echo "5. En base : " . $result['data']['title'] . " (" . $result['data']['status'] . ")" . PHP_EOL;

$result = $controller->changeStatus($id, 'en_cours');
assert($result['data']['status'] === 'in_progress');
echo "   Statut modifié : " . $result['data']['status'] . PHP_EOL;

foreach (['Controllers/TicketController.php', 'Services/TicketService.php'] as $file) {
    $source = file_get_contents(__DIR__ . '/../src/' . $file);
    foreach (['SELECT', 'INSERT', 'UPDATE', 'DELETE', 'PDO'] as $word) {
        assert(!str_contains($source, $word));
    }
}
echo "6. Aucun SQL dans le contrôleur ni dans le service" . PHP_EOL;

echo PHP_EOL . "Tous les tests sont passés." . PHP_EOL;