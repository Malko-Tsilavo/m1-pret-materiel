<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Models\Equipement;
use App\Models\Pret;

class PretController extends Controller
{
    public function retards(): void
    {
        $this->vue('retards', [
            'prets' => Pret::enRetard()
        ], 'Prêts en retard');
    }

    public function formulaire(): void
    {
        $this->vue('formulaire', [
            'equipements' => Equipement::disponibles(),
            'erreurs' => [],
            'valeurs' => []
        ], 'Nouveau prêt');
    }

    public function enregistrer(): void
    {
        $valeurs = [
            'equipement_id' => $this->requete->post('equipement_id'),
            'emprunteur' => $this->requete->post('emprunteur'),
            'email' => $this->requete->post('email'),
            'date_sortie' => $this->requete->post('date_sortie'),
            'date_retour_prevue' => $this->requete->post('date_retour_prevue'),
            'remarques' => $this->requete->post('remarques')
        ];

        $erreurs = Pret::valider($valeurs);

        if ($erreurs) {
            $this->vue('formulaire', [
                'equipements' => Equipement::disponibles(),
                'erreurs' => $erreurs,
                'valeurs' => $valeurs
            ], 'Nouveau prêt');

            return;
        }

        if (!Pret::enregistrer($valeurs)) {
            $erreurs['equipement_id'] = 'Cet équipement n’est plus disponible.';

            $this->vue('formulaire', [
                'equipements' => Equipement::disponibles(),
                'erreurs' => $erreurs,
                'valeurs' => $valeurs
            ], 'Nouveau prêt');

            return;
        }

        $this->rediriger('/equipements');
    }
}
