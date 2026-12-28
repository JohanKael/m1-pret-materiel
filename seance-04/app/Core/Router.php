<?php

namespace App\Core;

class Router
{
    private array $routes;

    public function __construct(array $routes)
    {
        $this->routes = $routes;
    }

    public function repartir(Request $request): void
    {
        $methode = $request->methode();
        $chemin = $request->chemin();

        $chemin_connu = false;

        foreach ($this->routes as [$methode_route, $motif, $action]) {
            if (preg_match($motif, $chemin, $trouve) !== 1) {
                continue;
            }

            $chemin_connu = true;

            if ($methode_route !== $methode) {
                continue;
            }

            array_shift($trouve);
            $action(...array_map('intval', $trouve));
            return;
        }

        if ($chemin_connu) {
            erreur(405, 'Méthode non autorisée pour cette adresse.');
        }

        erreur(404, 'Page introuvable.');
    }
}