<?php
class ReservationController {
    private $reservationModel;
    private $placeModel;
    private $notifModel;
    private $paiementModel;

    public function __construct() {
        $this->reservationModel = new ReservationModel();
        $this->placeModel = new PlaceModel();
        $this->notifModel = new NotificationModel();
        $this->paiementModel = new PaiementModel();
    }

    public function index() {
        Auth::requireLogin();
        $user = Auth::getUser();
        $reservations = $this->reservationModel->getByUtilisateur($user['id']);
        require_once __DIR__ . '/../views/reservation/liste.php';
    }

    public function creer() {
        Auth::requireLogin();
        $places = $this->placeModel->getLibres();
        $errors = [];
        $success = false;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $placeId = intval($_POST['place_id'] ?? 0);
            $debut = trim($_POST['date_debut'] ?? '');
            $fin = trim($_POST['date_fin'] ?? '');

            if (!$placeId) $errors[] = 'Veuillez sélectionner une place.';
            if (empty($debut)) $errors[] = 'Date de début requise.';
            if (empty($fin)) $errors[] = 'Date de fin requise.';
            if (!empty($debut) && !empty($fin) && strtotime($debut) >= strtotime($fin)) {
                $errors[] = 'La date de fin doit être après la date de début.';
            }
            if (!empty($debut) && strtotime($debut) < time()) {
                $errors[] = 'La date de début ne peut pas être dans le passé.';
            }

            if (empty($errors)) {
                if (!$this->placeModel->isDisponible($placeId, $debut, $fin)) {
                    $errors[] = 'Cette place n\'est pas disponible pour ces dates.';
                } else {
                    $montant = $this->placeModel->calculerMontant($placeId, $debut, $fin);
                    $user = Auth::getUser();
                    $id = $this->reservationModel->create($user['id'], $placeId, $debut, $fin, $montant);

                    $place = $this->placeModel->getById($placeId);
                    $this->notifModel->create($user['id'],
                        "Votre réservation pour la place {$place['numero']} du " . date('d/m/Y H:i', strtotime($debut)) . " au " . date('d/m/Y H:i', strtotime($fin)) . " a été créée. Montant : {$montant}€",
                        'reservation'
                    );
                    Logger::log($user['id'], 'Réservation créée', "Place: {$place['numero']}, Début: $debut, Fin: $fin");

                    header('Location: ' . BASE_URL . 'index.php?page=paiement&reservation_id=' . $id);
                    exit;
                }
            }
        }

        require_once __DIR__ . '/../views/reservation/creer.php';
    }

    public function annuler() {
        Auth::requireLogin();
        $id = intval($_GET['id'] ?? 0);
        $user = Auth::getUser();

        $reservation = $this->reservationModel->getById($id);
        if ($reservation && ($reservation['utilisateur_id'] == $user['id'] || Auth::isAdmin())) {
            $this->reservationModel->annuler($id);
            $this->placeModel->setStatut($reservation['place_id'], 'libre');
            $this->notifModel->create($reservation['utilisateur_id'],
                "Votre réservation pour la place {$reservation['place_numero']} a été annulée.",
                'reservation'
            );
            Logger::log($user['id'], 'Réservation annulée', "ID: $id");
        }

        $redirect = Auth::isAdmin() ? 'admin_reservations' : 'mes_reservations';
        header('Location: ' . BASE_URL . 'index.php?page=' . $redirect . '&success=annulee');
        exit;
    }

    public function modifier() {
        Auth::requireLogin();
        $id = intval($_GET['id'] ?? 0);
        $user = Auth::getUser();
        $reservation = $this->reservationModel->getById($id);
        $errors = [];

        if (!$reservation || $reservation['utilisateur_id'] != $user['id']) {
            header('Location: ' . BASE_URL . 'index.php?page=mes_reservations');
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $debut = trim($_POST['date_debut'] ?? '');
            $fin = trim($_POST['date_fin'] ?? '');

            if (empty($debut) || empty($fin)) $errors[] = 'Dates requises.';
            elseif (strtotime($debut) >= strtotime($fin)) $errors[] = 'Date fin doit être après date début.';
            elseif (!$this->placeModel->isDisponible($reservation['place_id'], $debut, $fin, $id)) {
                $errors[] = 'Place non disponible pour ces dates.';
            } else {
                $montant = $this->placeModel->calculerMontant($reservation['place_id'], $debut, $fin);
                $this->reservationModel->modifier($id, $debut, $fin, $montant);
                $this->notifModel->create($user['id'], "Votre réservation a été modifiée. Nouveau montant : {$montant}€", 'reservation');
                Logger::log($user['id'], 'Réservation modifiée', "ID: $id");
                header('Location: ' . BASE_URL . 'index.php?page=mes_reservations&success=modifiee');
                exit;
            }
        }

        require_once __DIR__ . '/../views/reservation/modifier.php';
    }

    public function disponibilite() {
        header('Content-Type: application/json');
        $placeId = intval($_GET['place_id'] ?? 0);
        $debut = $_GET['debut'] ?? '';
        $fin = $_GET['fin'] ?? '';

        if (!$placeId || !$debut || !$fin) {
            echo json_encode(['disponible' => false, 'error' => 'Paramètres manquants']);
            return;
        }

        $disponible = $this->placeModel->isDisponible($placeId, $debut, $fin);
        $montant = $disponible ? $this->placeModel->calculerMontant($placeId, $debut, $fin) : 0;

        echo json_encode(['disponible' => $disponible, 'montant' => $montant]);
    }
}
