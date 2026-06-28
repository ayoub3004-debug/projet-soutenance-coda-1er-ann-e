<?php
class ReservationModel {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    public function create($utilisateurId, $placeId, $debut, $fin, $montant) {
        $stmt = $this->db->prepare("INSERT INTO reservations (utilisateur_id, place_id, date_debut, date_fin, montant, statut) VALUES (?, ?, ?, ?, ?, 'en_attente')");
        $stmt->execute([$utilisateurId, $placeId, $debut, $fin, $montant]);
        return $this->db->lastInsertId();
    }

    public function getById($id) {
        $stmt = $this->db->prepare("
            SELECT r.*, u.nom as utilisateur_nom, u.email as utilisateur_email, p.numero as place_numero, p.type as place_type
            FROM reservations r
            JOIN utilisateurs u ON r.utilisateur_id = u.id
            JOIN places p ON r.place_id = p.id
            WHERE r.id = ?
        ");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function getByUtilisateur($utilisateurId) {
        $stmt = $this->db->prepare("
            SELECT r.*, p.numero as place_numero, p.type as place_type
            FROM reservations r
            JOIN places p ON r.place_id = p.id
            WHERE r.utilisateur_id = ?
            ORDER BY r.date_creation DESC
        ");
        $stmt->execute([$utilisateurId]);
        return $stmt->fetchAll();
    }

    public function getAll() {
        return $this->db->query("
            SELECT r.*, u.nom as utilisateur_nom, u.email as utilisateur_email, p.numero as place_numero
            FROM reservations r
            JOIN utilisateurs u ON r.utilisateur_id = u.id
            JOIN places p ON r.place_id = p.id
            ORDER BY r.date_creation DESC
        ")->fetchAll();
    }

    public function updateStatut($id, $statut) {
        $stmt = $this->db->prepare("UPDATE reservations SET statut = ? WHERE id = ?");
        return $stmt->execute([$statut, $id]);
    }

    public function annuler($id, $utilisateurId = null) {
        if ($utilisateurId) {
            $stmt = $this->db->prepare("UPDATE reservations SET statut = 'annulee' WHERE id = ? AND utilisateur_id = ?");
            return $stmt->execute([$id, $utilisateurId]);
        }
        $stmt = $this->db->prepare("UPDATE reservations SET statut = 'annulee' WHERE id = ?");
        return $stmt->execute([$id]);
    }

    public function getStats() {
        return $this->db->query("
            SELECT 
                COUNT(*) as total,
                SUM(statut = 'en_attente') as en_attente,
                SUM(statut = 'confirmee') as confirmees,
                SUM(statut = 'annulee') as annulees,
                SUM(statut = 'terminee') as terminees,
                SUM(montant) as revenus_total
            FROM reservations
        ")->fetch();
    }

    public function getProchaines($utilisateurId) {
        $stmt = $this->db->prepare("
            SELECT r.*, p.numero as place_numero
            FROM reservations r
            JOIN places p ON r.place_id = p.id
            WHERE r.utilisateur_id = ? AND r.statut = 'confirmee' AND r.date_debut > NOW()
            ORDER BY r.date_debut ASC
            LIMIT 5
        ");
        $stmt->execute([$utilisateurId]);
        return $stmt->fetchAll();
    }

    public function confirmer($id) {
        $stmt = $this->db->prepare("UPDATE reservations SET statut = 'confirmee' WHERE id = ?");
        return $stmt->execute([$id]);
    }

    public function terminer($id) {
        $stmt = $this->db->prepare("UPDATE reservations SET statut = 'terminee' WHERE id = ?");
        return $stmt->execute([$id]);
    }

    public function modifier($id, $debut, $fin, $montant) {
        $stmt = $this->db->prepare("UPDATE reservations SET date_debut=?, date_fin=?, montant=? WHERE id=?");
        return $stmt->execute([$debut, $fin, $montant, $id]);
    }
}
