<?php

const STATUS_LABELS = [
    'open' => ['Ouvert', 'text-bg-primary'],
    'in_progress' => ['En cours', 'text-bg-info'],
    'waiting' => ['En attente', 'text-bg-warning'],
    'closed' => ['Fermé', 'text-bg-success'],
];

const PRIORITY_LABELS = [
    'low' => ['Basse', 'text-bg-secondary'],
    'normal' => ['Normale', 'text-bg-light border'],
    'high' => ['Haute', 'text-bg-warning'],
    'urgent' => ['Critique', 'text-bg-danger'],
];

function badge(array $labels, string $value): string
{
    [$label, $class] = $labels[$value] ?? [$value, 'text-bg-secondary'];

    return '<span class="badge ' . e($class) . '">' . e($label) . '</span>';
}

function status_badge(string $status): string
{
    return badge(STATUS_LABELS, $status);
}

function priority_badge(string $priority): string
{
    return badge(PRIORITY_LABELS, $priority);
}

function flash(string $type, string $message): void
{
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

function take_flash(): ?array
{
    $flash = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);

    return $flash;
}

function field_class(array $errors, string $field): string
{
    return isset($errors[$field]) ? ' is-invalid' : '';
}

function field_error(array $errors, string $field): string
{
    if (!isset($errors[$field])) {
        return '';
    }

    return '<div id="' . e($field) . '-error" class="invalid-feedback">' . e($errors[$field]) . '</div>';
}

function old(string $field, string $default = ''): string
{
    $value = $_POST[$field] ?? $default;

    return is_string($value) ? $value : $default;
}
