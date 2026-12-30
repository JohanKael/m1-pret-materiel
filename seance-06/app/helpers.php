<?php

function chemin_courant(): string
{
    $chemin = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?: '/';
    return $chemin === '/' ? '/' : rtrim($chemin, '/');
}


// Échappe un texte avant affichage dans une page HTML.
function e(?string $texte): string
{
    return htmlspecialchars($texte ?? '', ENT_QUOTES, 'UTF-8');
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


// Retourne une URL.
function url(string $chemin): string
{
    return $chemin;
}


// Affiche une vue avec les données et le layout.
function vue(string $gabarit, array $donnees = [], string $titre = ''): void
{
    extract($donnees);

    ob_start();

    require RACINE . '/app/Views/' . $gabarit . '.php';

    $contenu = ob_get_clean();

    require RACINE . '/app/Views/layout.php';
}


// Redirige vers une URL.
function rediriger(string $chemin): void
{
    header('Location: ' . url($chemin));
    exit;
}


// Affiche une page d'erreur.
function erreur(int $code, string $message): void
{
    Flight::response()->status($code);

    Flight::render('erreur', [
        'message' => $message,
        'code' => $code,
    ], 'contenu');

    Flight::render('layout', [
        'titre' => 'Erreur ' . $code,
    ]);

    exit;
}


// Démarre la session si elle n'est pas déjà active.
function demarrer_session(): void
{
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
}

function definir_message(string $message): void
{
    demarrer_session();

    $_SESSION['flash'] = $message;
}

function recuperer_message(): ?string
{
    demarrer_session();

    $message = $_SESSION['flash'] ?? null;

    unset($_SESSION['flash']);

    return $message;
}

function afficher(string $gabarit, array $donnees = [], string $titre = ''): void
{
    Flight::render($gabarit, $donnees, 'contenu');

    Flight::render('layout', [
        'titre' => $titre,
    ]);
}