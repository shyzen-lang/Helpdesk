<?php
require_once __DIR__ . '/helpers.php';

$currentUser = $_SESSION['user'] ?? null;
$flashMessage = take_flash();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($pageTitle ?? 'Helpdesk') ?> - Helpdesk</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
</head>
<body class="bg-light">
<nav class="navbar navbar-expand-md navbar-dark bg-dark mb-4">
    <div class="container">
        <a class="navbar-brand fw-bold" href="/tickets.php">Helpdesk</a>

        <?php if ($currentUser !== null): ?>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav"
                    aria-controls="mainNav" aria-expanded="false" aria-label="Afficher le menu">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="mainNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item"><a class="nav-link" href="/tickets.php">Tickets</a></li>
                    <li class="nav-item"><a class="nav-link" href="/create-ticket.php">Nouveau ticket</a></li>
                </ul>

                <span class="navbar-text me-3">
                    <?= e($currentUser['firstname'] . ' ' . $currentUser['lastname']) ?>
                    <span class="badge text-bg-secondary"><?= e($currentUser['role']) ?></span>
                </span>

                <form method="post" action="/logout.php" class="d-flex">
                    <?= csrf_field() ?>
                    <button type="submit" class="btn btn-outline-light btn-sm">Se déconnecter</button>
                </form>
            </div>
        <?php endif; ?>
    </div>
</nav>

<main class="container pb-5">
    <?php if ($flashMessage !== null): ?>
        <div class="alert alert-<?= e($flashMessage['type']) ?>" role="alert">
            <?= e($flashMessage['message']) ?>
        </div>
    <?php endif; ?>
