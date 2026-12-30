<?php

function e(?string $s): string
{
    return htmlspecialchars((string) $s, ENT_QUOTES, 'UTF-8');
}

function classe_etat(string $etat): string
{
    return match ($etat) {
        'Disponible' => 'text-bg-success',
        'Prêté'      => 'text-bg-warning',
        'En panne'   => 'text-bg-danger',
        default      => 'text-bg-secondary',
    };
}

function formatDate(?string $date): string
{
    if ($date === null || $date === '') {
        return '—';
    }
    $dt = DateTime::createFromFormat('Y-m-d', $date);
    return $dt ? $dt->format('d/m/Y') : $date;
}

function url(string $chemin = '/'): string
{
    return '/' . ltrim($chemin, '/');
}

function chemin_courant(): string
{
    $chemin = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?: '/';
    return rtrim($chemin, '/') ?: '/';
}

// Message affiché une seule fois, à la page suivante
function flash(string $message): void
{
    $_SESSION['flash'] = $message;
}

function lire_flash(): ?string
{
    $message = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);
    return $message;
}

function vue(string $gabarit, array $donnees = [], string $titre = ''): void
{
    extract($donnees); 
    ob_start();
    require DOSSIER_TEMPLATES . "/$gabarit.php";
    $contenu = ob_get_clean();
    $flash = lire_flash();
    require DOSSIER_TEMPLATES . '/layout.php';
}

function erreur(int $code, string $message): void
{
    http_response_code($code);
    vue('erreur', ['message' => $message], "Erreur $code");
}

function rediriger(string $chemin): never
{
    header('Location: ' . url($chemin), true, 303);
    exit;
}