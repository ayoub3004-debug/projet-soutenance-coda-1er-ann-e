<?php
session_start();

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../core/Database.php';
require_once __DIR__ . '/../core/Logger.php';
require_once __DIR__ . '/../core/Auth.php';
require_once __DIR__ . '/../app/models/UtilisateurModel.php';
require_once __DIR__ . '/../app/models/PlaceModel.php';
require_once __DIR__ . '/../app/models/ReservationModel.php';
require_once __DIR__ . '/../app/models/PaiementModel.php';
require_once __DIR__ . '/../app/controllers/AuthController.php';
require_once __DIR__ . '/../app/controllers/UserController.php';
require_once __DIR__ . '/../app/controllers/AdminController.php';
require_once __DIR__ . '/../app/controllers/ReservationController.php';
require_once __DIR__ . '/../app/controllers/PaiementController.php';

$page = $_GET['page'] ?? 'login';

$routes = [
    'login'                => [AuthController::class, 'login'],
    'register'             => [AuthController::class, 'register'],
    'logout'               => [AuthController::class, 'logout'],
    'dashboard'            => [UserController::class, 'dashboard'],
    'profil'               => [UserController::class, 'profil'],
    'notifications'        => [UserController::class, 'notifications'],
    'mes_reservations'     => [ReservationController::class, 'index'],
    'nouvelle_reservation' => [ReservationController::class, 'creer'],
    'annuler_reservation'  => [ReservationController::class, 'annuler'],
    'modifier_reservation' => [ReservationController::class, 'modifier'],
    'disponibilite'        => [ReservationController::class, 'disponibilite'],
    'paiement'             => [PaiementController::class, 'index'],
    'admin_dashboard'      => [AdminController::class, 'dashboard'],
    'admin_places'         => [AdminController::class, 'places'],
    'admin_reservations'   => [AdminController::class, 'reservations'],
    'admin_utilisateurs'   => [AdminController::class, 'utilisateurs'],
    'admin_paiements'      => [AdminController::class, 'paiements'],
];

if (isset($routes[$page])) {
    [$class, $method] = $routes[$page];
    $controller = new $class();
    $controller->$method();
} else {
    header('Location: ' . BASE_URL . 'index.php?page=login');
    exit;
}
