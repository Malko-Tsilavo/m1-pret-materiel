<?php

use App\Controllers\AccueilController;
use App\Controllers\EquipementController;
use App\Controllers\PretController;

Flight::route('GET /', [AccueilController::class, 'index']);
Flight::route('GET /equipements', [EquipementController::class, 'liste']);
Flight::route('GET /equipements/@id:[0-9]+', [EquipementController::class, 'detail']);
Flight::route('GET /api/equipements', [EquipementController::class, 'apiListe']);
Flight::route('GET /api/equipements/@id:[0-9]+', [EquipementController::class, 'apiDetail']);
Flight::route('GET /prets/nouveau', [PretController::class, 'formulaire']);
Flight::route('GET /prets/retards', [PretController::class, 'retards']);
Flight::route('POST /prets/nouveau', [PretController::class, 'enregistrer']);
