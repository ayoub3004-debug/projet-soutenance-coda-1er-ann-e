<?php
class PaiementController {
    private $paiementModel;
    private $reservationModel;
    private $placeModel;
    private $notifModel;

    public function __construct() {
        $this->paiementModel = new PaiementModel();
        $this->reservationModel = new ReservationModel();
        $this->placeModel = new PlaceModel();
        $this->notifModel = new NotificationModel();
    }

    public function index() {
        Auth::requireLogin();
        $reservationId = intval($_GET['reservation_id'] ?? 0);
        $user = Auth::getUser();
        $reservation = $this->reservationModel->getById($reservationId);

        if (!$reservation || $reservation['utilisateur_id'] != $user['id']) {
            header('Location: ' . BASE_URL . 'index.php?page=mes_reservations');
            exit;
        }

        $errors = [];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $methode = $_POST['methode'] ?? '';
            if (!in_array($methode, ['carte', 'paypal'])) {
                $errors[] = 'Méthode de paiement invalide.';
            } else {
                $this->paiementModel->create($reservationId, $reservation['montant'], $methode);
                $this->reservationModel->confirmer($reservationId);
                $this->placeModel->setStatut($reservation['place_id'], 'occupee');
                $this->notifModel->create($user['id'],
                    "Paiement de {$reservation['montant']}€ reçu pour la place {$reservation['place_numero']}. Votre réservation est confirmée !",
                    'paiement'
                );
                Logger::log($user['id'], 'Paiement effectué', "Réservation: $reservationId, Montant: {$reservation['montant']}€");
                header('Location: ' . BASE_URL . 'index.php?page=mes_reservations&success=paiement');
                exit;
            }
        }

        require_once __DIR__ . '/../views/reservation/paiement.php';
    }
}
