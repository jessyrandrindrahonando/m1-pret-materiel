<?php

function router(array $routes, string $methode, string $uri): void
{
    $chemin = rtrim((string) parse_url($uri, PHP_URL_PATH), '/') ?: '/';
    $autorisees = [];

    foreach ($routes as [$verbe, $motif, $action]) {
        if (!preg_match($motif, $chemin, $captures)) {
            continue;
        }
        if ($verbe !== $methode) {
            $autorisees[] = $verbe;
            continue;
        }
        $action(...array_map('intval', array_slice($captures, 1)));
        return;
    }

    if ($autorisees) {
        header('Allow: ' . implode(', ', $autorisees));
        erreur(405, 'Méthode non autorisée pour cette adresse.');
        return;
    }

    erreur(404, 'Page introuvable.');
}
