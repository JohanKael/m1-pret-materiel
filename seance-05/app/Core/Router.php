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

            [$classe, $methode_controleur] = $action;

            array_shift($trouve);

            $parametres = array_map('intval', $trouve);

            $controleur = new $classe($request);

            $controleur->$methode_controleur(...$parametres);

            return;
        }

        if ($chemin_connu) {
            $controleur = new Controller($request);
            $controleur->erreur(405, 'Méthode non autorisée pour cette adresse.');
        }

        $controleur = new Controller($request);
        $controleur->erreur(404, 'Page introuvable.');
    }
}