<?php
class AdminController {
    private $userModel;
    private $placeModel;
    private $reservationModel;
    private $paiementModel;
    private $notifModel;

    public function __construct() {
        $this->userModel = new UtilisateurModel();
        $this->placeModel = new PlaceModel();
        $this->reservationModel = new ReservationModel();
        $this->paiementModel = new PaiementModel();
        $this->notifModel = new NotificationModel();
    }

    public function dashboard() {
        Auth::requireAdmin();
        $statsPlaces = $this->placeModel->getStats();
        $statsReservations = $this->reservationModel->getStats();
        $statsPaiements = $this->paiementModel->getStats();
        $utilisateurs = $this->userModel->getAll();
        require_once __DIR__ . '/../views/admin/dashboard.php';
    }

    public function places() {
        Auth::requireAdmin();
        $places = $this->placeModel->getAll();
        $errors = [];
        $success = false;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $action = $_POST['action'] ?? '';
            if ($action === 'creer') {
                $numero = trim($_POST['numero'] ?? '');
                $type = $_POST['type'] ?? 'normale';
                $tarifHeure = floatval($_POST['tarif_heure'] ?? 2);
                $tarifNuit = floatval($_POST['tarif_nuit'] ?? 1);
                $tarifWeekend = floatval($_POST['tarif_weekend'] ?? 3);
                $description = trim($_POST['description'] ?? '');
                if (empty($numero)) {
                    $errors[] = 'Numéro de place requis.';
                } else {
                    $this->placeModel->create($numero, $type, $tarifHeure, $tarifNuit, $tarifWeekend, $description);
                    Logger::log($_SESSION['user_id'], 'Place créée', "Numéro: $numero");
                    $success = true;
                    $places = $this->placeModel->getAll();
                }
            } elseif ($action === 'supprimer') {
                $id = intval($_POST['id'] ?? 0);
                $this->placeModel->delete($id);
                Logger::log($_SESSION['user_id'], 'Place supprimée', "ID: $id");
                $success = true;
                $places = $this->placeModel->getAll();
            } elseif ($action === 'modifier') {
                $id = intval($_POST['id'] ?? 0);
                $this->placeModel->update($id, $_POST['numero'], $_POST['type'], $_POST['tarif_heure'], $_POST['tarif_nuit'], $_POST['tarif_weekend'], $_POST['description'] ?? '');
                Logger::log($_SESSION['user_id'], 'Place modifiée', "ID: $id");
                $success = true;
                $places = $this->placeModel->getAll();
            }
        }
        require_once __DIR__ . '/../views/admin/places.php';
    }

    public function reservations() {
        Auth::requireAdmin();
        $reservations = $this->reservationModel->getAll();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $action = $_POST['action'] ?? '';
            $id = intval($_POST['id'] ?? 0);
            $reservation = $this->reservationModel->getById($id);

            if ($action === 'confirmer' && $reservation) {
                $this->reservationModel->confirmer($id);
                $this->placeModel->setStatut($reservation['place_id'], 'occupee');
                $this->notifModel->create($reservation['utilisateur_id'], "Votre réservation pour la place {$reservation['place_numero']} a été confirmée !", 'reservation');
                Logger::log($_SESSION['user_id'], 'Réservation confirmée', "ID: $id");
            } elseif ($action === 'terminer' && $reservation) {
                $this->reservationModel->terminer($id);
                $this->placeModel->setStatut($reservation['place_id'], 'libre');
                $this->notifModel->create($reservation['utilisateur_id'], "Votre réservation pour la place {$reservation['place_numero']} est terminée. Merci !", 'reservation');
                Logger::log($_SESSION['user_id'], 'Réservation terminée', "ID: $id");
            } elseif ($action === 'annuler' && $reservation) {
                $this->reservationModel->annuler($id);
                $this->placeModel->setStatut($reservation['place_id'], 'libre');
                $this->notifModel->create($reservation['utilisateur_id'], "Votre réservation pour la place {$reservation['place_numero']} a été annulée par l'administrateur.", 'reservation');
                Logger::log($_SESSION['user_id'], 'Réservation annulée par admin', "ID: $id");
            }
            $reservations = $this->reservationModel->getAll();
        }
        require_once __DIR__ . '/../views/admin/reservations.php';
    }

    public function utilisateurs() {
        Auth::requireAdmin();
        $utilisateurs = $this->userModel->getAll();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $action = $_POST['action'] ?? '';
            $id = intval($_POST['id'] ?? 0);
            if ($action === 'toggle') {
                $this->userModel->toggleActif($id);
                Logger::log($_SESSION['user_id'], 'Statut utilisateur modifié', "ID: $id");
            } elseif ($action === 'supprimer' && $id != $_SESSION['user_id']) {
                $this->userModel->delete($id);
                Logger::log($_SESSION['user_id'], 'Utilisateur supprimé', "ID: $id");
            }
            $utilisateurs = $this->userModel->getAll();
        }
        require_once __DIR__ . '/../views/admin/utilisateurs.php';
    }

    public function paiements() {
        Auth::requireAdmin();
        $paiements = $this->paiementModel->getAll();
        $stats = $this->paiementModel->getStats();
        require_once __DIR__ . '/../views/admin/paiements.php';
    }
}
