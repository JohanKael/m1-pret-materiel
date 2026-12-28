<?php

namespace App\Core;

class Controller
{
    protected Request $request;

    public function __construct(Request $request)
    {
        $this->request = $request;
    }

    public function vue(string $gabarit, array $donnees = [], string $titre = ''): void
    {
        extract($donnees);

        ob_start();

        require RACINE . '/app/Views/' . $gabarit . '.php';

        $contenu = ob_get_clean();

        require RACINE . '/app/Views/layout.php';
    }

    public function rediriger(string $chemin): void
    {
        header('Location: ' . url($chemin));
        exit;
    }

    public function erreur(int $code, string $message): void
    {
        http_response_code($code);

        $this->vue('erreur', [
            'message' => $message,
            'code' => $code,
        ], 'Erreur ' . $code);

        exit;
    }
}