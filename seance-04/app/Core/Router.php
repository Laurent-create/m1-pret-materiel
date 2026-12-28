<?php

namespace App\Core;

class Router
{
    private array $routes;

    public function __construct(array $routes)
    {
        $this->routes = $routes;
    }

    public function motif_route(string $route): array
    {
        $segments = explode('/', $route);
        $parametres = [];
        foreach ($segments as &$segment) {
            if (preg_match('/^\{([a-zA-Z_][a-zA-Z0-9_]*)\}$/', $segment, $correspondance) === 1) {
                $parametres[] = $correspondance[1];
                $segment = '(\d+)';
            } else {
                $segment = preg_quote($segment, '#');
            }
        }
        unset($segment);
        return ['#^' . implode('/', $segments) . '$#', $parametres];
    }

    public function repartir(Request $requete): void
    {
        $cheminConnu = false;
        foreach ($this->routes as [$methode, $route, $action]) {
            [$motif, $parametres] = $this->motif_route($route);
            if (preg_match($motif, $requete->chemin(), $trouve) !== 1) {
                continue;
            }
            $cheminConnu = true;
            if ($methode !== $requete->methode()) {
                continue;
            }
            array_shift($trouve);
            [$classe, $methodeAction] = $action;
            $controleur = new $classe($requete);
            $controleur->$methodeAction(...array_map('intval', $trouve));
            return;
        }

        $controleur = new Controller($requete);
        if ($cheminConnu) {
            $controleur->erreur(405, 'Méthode non autorisée pour cette adresse.');
            return;
        }
        $controleur->erreur(404, 'Page introuvable.');
    }
}
