<?php
namespace App\Controllers;

use App\Models\Equipement;
use App\Models\Pret;
use flight\Engine;

class EquipementController
{
    public function __construct(private Engine $app)
    {
    }

    public function liste(): void
    {
        $requete = \Flight::request()->query;

        $recherche = trim((string) ($requete['q'] ?? ''));
        $etat = trim((string) ($requete['etat'] ?? ''));

        $equipements = Equipement::tous($recherche, $etat);

        afficher('liste', [
            'equipements' => $equipements,
            'q' => $recherche,
            'etat' => $etat
        ], 'Liste des équipements');
    }

    public function apiListe(): void
    {
        \Flight::json(Equipement::tous());
    }

    public function apiDetail(string $id): void
    {
        $equipement = Equipement::trouver((int) $id);

        if (!$equipement) {
            \Flight::json(['message' => 'Équipement introuvable.'], 404);
            return;
        }

        \Flight::json($equipement);
    }

    public function detail(string $id): void
    {
        $equipement = Equipement::trouver((int) $id);

        if (!$equipement) {
            \Flight::halt(404, 'Équipement introuvable.');
        }

        $prets = Pret::pourEquipement((int) $id);

        afficher('detail', [
            'equipement' => $equipement,
            'prets' => $prets
        ], 'Détail de l’équipement');
    }
}
