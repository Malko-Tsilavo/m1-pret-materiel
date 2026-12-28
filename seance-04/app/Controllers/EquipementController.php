<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Models\Equipement;

class EquipementController extends Controller
{
    public function liste(): void
    {
        $recherche = $this->requete->get('q');
        $equipements = Equipement::tous($recherche);

        $this->vue('liste', [
            'equipements' => $equipements,
            'recherche' => $recherche
        ], 'Liste des équipements');
    }

    public function detail(string $id): void
    {
        $equipement = Equipement::trouver((int) $id);

        if (!$equipement) {
            $this->erreur(404, 'Équipement introuvable.');
        }

        $this->vue('detail', [
            'equipement' => $equipement
        ], 'Détail de l’équipement');
    }
}
