<?php
class PaiementModel {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    public function create($reservationId, $montant, $methode) {
        $reference = 'PAY-' . strtoupper(uniqid());
        $stmt = $this->db->prepare("INSERT INTO paiements (reservation_id, montant, methode, statut, reference) VALUES (?, ?, ?, 'paye', ?)");
        $stmt->execute([$reservationId, $montant, $methode, $reference]);
        return $this->db->lastInsertId();
    }

    public function getByReservation($reservationId) {
        $stmt = $this->db->prepare("SELECT * FROM paiements WHERE reservation_id = ?");
        $stmt->execute([$reservationId]);
        return $stmt->fetch();
    }

    public function getAll() {
        return $this->db->query("
            SELECT p.*, r.montant as montant_reservation, u.nom as utilisateur_nom, pl.numero as place_numero
            FROM paiements p
            JOIN reservations r ON p.reservation_id = r.id
            JOIN utilisateurs u ON r.utilisateur_id = u.id
            JOIN places pl ON r.place_id = pl.id
            ORDER BY p.date_paiement DESC
        ")->fetchAll();
    }

    public function getStats() {
        return $this->db->query("
            SELECT 
                COUNT(*) as total,
                SUM(montant) as revenus,
                SUM(statut = 'paye') as payes,
                SUM(statut = 'rembourse') as rembourses
            FROM paiements
        ")->fetch();
    }

    public function rembourser($id) {
        $stmt = $this->db->prepare("UPDATE paiements SET statut = 'rembourse' WHERE id = ?");
        return $stmt->execute([$id]);
    }
}

class NotificationModel {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    public function create($utilisateurId, $message, $type = 'reservation') {
        $stmt = $this->db->prepare("INSERT INTO notifications (utilisateur_id, message, type) VALUES (?, ?, ?)");
        return $stmt->execute([$utilisateurId, $message, $type]);
    }

    public function getByUtilisateur($utilisateurId, $limit = 10) {
        $stmt = $this->db->prepare("SELECT * FROM notifications WHERE utilisateur_id = ? ORDER BY date_creation DESC LIMIT ?");
        $stmt->execute([$utilisateurId, $limit]);
        return $stmt->fetchAll();
    }

    public function getNonLues($utilisateurId) {
        $stmt = $this->db->prepare("SELECT COUNT(*) FROM notifications WHERE utilisateur_id = ? AND lu = 0");
        $stmt->execute([$utilisateurId]);
        return $stmt->fetchColumn();
    }

    public function marquerLues($utilisateurId) {
        $stmt = $this->db->prepare("UPDATE notifications SET lu = 1 WHERE utilisateur_id = ?");
        return $stmt->execute([$utilisateurId]);
    }
}
