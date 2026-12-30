<?php
namespace App\Controllers;

use App\Models\Equipement;
use flight\Engine;

class AccueilController
{
    public function __construct(private Engine $app)
    {
    }

    public function index(): void
    {
        $decompte = Equipement::decompte();

        afficher('accueil', [
            'total' => array_sum($decompte),
            'disponibles' => $decompte['Disponible'] ?? 0,
            'pretes' => $decompte['Prêté'] ?? 0,
            'pannes' => $decompte['En panne'] ?? 0
        ], 'Accueil');
    }
}
