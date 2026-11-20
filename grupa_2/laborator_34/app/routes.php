<?php

use App\Controllers\HomeController;
use App\Controllers\EquipmentController;
use App\Controllers\EquipmentReportController;

$app->get("/", [HomeController::class, 'index']);
//Creare
$app->get("/equipments/create", [EquipmentController::class, 'create']);
$app->post("/equipments", [EquipmentController::class, 'store']);
//Equipment
$app->get("/equipments", [EquipmentController::class, 'index']);
$app->get("/equipments/report/pdf", [EquipmentReportController::class, 'report']);
$app->get("/equipments/{equipment}", [EquipmentController::class, 'show']);
//Editare
$app->get("/equipments/{equipment}/edit", [EquipmentController::class, 'edit']);
$app->put("/equipments/{equipment}", [EquipmentController::class, 'update']);
//Stergere
$app->delete("/equipments/{equipment}", [EquipmentController::class, 'delete']);