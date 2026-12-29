<?php
namespace App\Controllers;

use App\Models\Equipement;
use App\Models\Pret;
use flight\Engine;

class PretController
{
    public function __construct(private Engine $app)
    {
    }

    public function formulaire(): void
    {
        $equipements = Equipement::disponibles();

        afficher('formulaire', [
            'equipements' => $equipements,
            'erreurs' => [],
            'valeurs' => []
        ], 'Nouveau prêt');
    }

    public function retards(): void
    {
        $prets = Pret::enRetard();

        afficher('retards', [
            'prets' => $prets
        ], 'Prêts en retard');
    }

    public function enregistrer(): void
    {
        $donnees = \Flight::request()->data;

        $valeurs = [
            'equipement_id' => trim((string) ($donnees->equipement_id ?? '')),
            'emprunteur' => trim((string) ($donnees->emprunteur ?? '')),
            'email' => trim((string) ($donnees->email ?? '')),
            'date_sortie' => trim((string) ($donnees->date_sortie ?? '')),
            'date_retour_prevue' => trim((string) ($donnees->date_retour_prevue ?? '')),
            'remarques' => trim((string) ($donnees->remarques ?? ''))
        ];

        $erreurs = Pret::valider($valeurs);

        if ($erreurs) {
            $equipements = Equipement::disponibles();

            afficher('formulaire', [
                'equipements' => $equipements,
                'erreurs' => $erreurs,
                'valeurs' => $valeurs
            ], 'Nouveau prêt');
            return;
        }

        if (!Pret::enregistrer($valeurs)) {
            $erreurs['equipement_id'] = 'Cet équipement n’est plus disponible.';
            $equipements = Equipement::disponibles();

            afficher('formulaire', [
                'equipements' => $equipements,
                'erreurs' => $erreurs,
                'valeurs' => $valeurs
            ], 'Nouveau prêt');
            return;
        }

        $this->app->redirect('/equipements');
    }
}
