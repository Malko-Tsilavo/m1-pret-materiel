<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Models\Equipement;

class AccueilController extends Controller
{
    public function index(): void
    {
        $decompte = Equipement::decompte();

        $this->vue('accueil', [
            'total' => array_sum($decompte),
            'disponibles' => $decompte['Disponible'] ?? 0,
            'pretes' => $decompte['Prêté'] ?? 0,
            'pannes' => $decompte['En panne'] ?? 0
        ], 'Accueil');
    }
}
