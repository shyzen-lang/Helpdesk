<?php

// À inclure en haut de chaque page privée

require_once __DIR__ . '/session.php';

if (!isset($_SESSION['user'])) {
    header('Location: /login.php');
    exit;
}
