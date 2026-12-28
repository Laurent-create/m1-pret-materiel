<?php

namespace App\Core;

class Router
{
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

    public function repartir(string $methode, string $chemin, array $routes): void
    {
        $chemin_connu = false;

        foreach ($routes as [$methode_route, $route, $action]) {
            [$motif, $parametres] = motif_route($route);
            if (preg_match($motif, $chemin, $trouve) !== 1) {
                continue;
            }
            $chemin_connu = true;

            if ($methode_route !== $methode) {
                continue;
            }

            $arguments = [];
            foreach ($parametres as $index => $parametre) {
                $arguments[] = (int) $trouve[$index + 1];
            }
            $action(...$arguments);
            return;
        }

        if ($chemin_connu) {
            erreur(405, 'Méthode non autorisée pour cette adresse.');
            return;
        }
        erreur(404, 'Page introuvable.');
    }
}
