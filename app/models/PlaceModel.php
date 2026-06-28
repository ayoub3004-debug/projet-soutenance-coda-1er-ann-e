<?php
class PlaceModel {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    public function getAll() {
        return $this->db->query("SELECT * FROM places ORDER BY numero")->fetchAll();
    }

    public function getLibres() {
        return $this->db->query("SELECT * FROM places WHERE statut = 'libre' ORDER BY numero")->fetchAll();
    }

    public function getById($id) {
        $stmt = $this->db->prepare("SELECT * FROM places WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function create($numero, $type, $tarifHeure, $tarifNuit, $tarifWeekend, $description) {
        $stmt = $this->db->prepare("INSERT INTO places (numero, type, tarif_heure, tarif_nuit, tarif_weekend, description) VALUES (?, ?, ?, ?, ?, ?)");
        return $stmt->execute([$numero, $type, $tarifHeure, $tarifNuit, $tarifWeekend, $description]);
    }

    public function update($id, $numero, $type, $tarifHeure, $tarifNuit, $tarifWeekend, $description) {
        $stmt = $this->db->prepare("UPDATE places SET numero=?, type=?, tarif_heure=?, tarif_nuit=?, tarif_weekend=?, description=? WHERE id=?");
        return $stmt->execute([$numero, $type, $tarifHeure, $tarifNuit, $tarifWeekend, $description, $id]);
    }

    public function delete($id) {
        $stmt = $this->db->prepare("DELETE FROM places WHERE id = ?");
        return $stmt->execute([$id]);
    }

    public function setStatut($id, $statut) {
        $stmt = $this->db->prepare("UPDATE places SET statut = ? WHERE id = ?");
        return $stmt->execute([$statut, $id]);
    }

    public function isDisponible($placeId, $debut, $fin, $excludeReservationId = null) {
        $sql = "SELECT COUNT(*) FROM reservations 
                WHERE place_id = ? 
                AND statut NOT IN ('annulee', 'terminee')
                AND NOT (date_fin <= ? OR date_debut >= ?)";
        $params = [$placeId, $debut, $fin];
        if ($excludeReservationId) {
            $sql .= " AND id != ?";
            $params[] = $excludeReservationId;
        }
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchColumn() == 0;
    }

    public function calculerMontant($placeId, $debut, $fin) {
        $place = $this->getById($placeId);
        if (!$place) return 0;

        $dateDebut = new DateTime($debut);
        $dateFin = new DateTime($fin);
        $dureeHeures = ($dateFin->getTimestamp() - $dateDebut->getTimestamp()) / 3600;

        $jourSemaine = (int)$dateDebut->format('N');
        $heure = (int)$dateDebut->format('H');

        if ($jourSemaine >= 6) {
            $tarif = $place['tarif_weekend'];
        } elseif ($heure >= 20 || $heure < 8) {
            $tarif = $place['tarif_nuit'];
        } else {
            $tarif = $place['tarif_heure'];
        }

        return round($dureeHeures * $tarif, 2);
    }

    public function getStats() {
        return $this->db->query("
            SELECT 
                COUNT(*) as total,
                SUM(statut = 'libre') as libres,
                SUM(statut = 'occupee') as occupees,
                SUM(type = 'normale') as normales,
                SUM(type = 'handicapee') as handicapees,
                SUM(type = 'reservee') as reservees
            FROM places
        ")->fetch();
    }
}
