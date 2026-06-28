<?php
class UtilisateurModel {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    public function findByEmail($email) {
        $stmt = $this->db->prepare("SELECT * FROM utilisateurs WHERE email = ?");
        $stmt->execute([$email]);
        return $stmt->fetch();
    }

    public function findById($id) {
        $stmt = $this->db->prepare("SELECT * FROM utilisateurs WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function create($nom, $email, $telephone, $password) {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $this->db->prepare("INSERT INTO utilisateurs (nom, email, telephone, mot_de_passe) VALUES (?, ?, ?, ?)");
        $stmt->execute([$nom, $email, $telephone, $hash]);
        return $this->db->lastInsertId();
    }

    public function update($id, $nom, $email, $telephone) {
        $stmt = $this->db->prepare("UPDATE utilisateurs SET nom=?, email=?, telephone=? WHERE id=?");
        return $stmt->execute([$nom, $email, $telephone, $id]);
    }

    public function updatePassword($id, $password) {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $this->db->prepare("UPDATE utilisateurs SET mot_de_passe=? WHERE id=?");
        return $stmt->execute([$hash, $id]);
    }

    public function getAll() {
        return $this->db->query("SELECT id, nom, email, telephone, role, actif, date_creation FROM utilisateurs ORDER BY date_creation DESC")->fetchAll();
    }

    public function toggleActif($id) {
        $stmt = $this->db->prepare("UPDATE utilisateurs SET actif = NOT actif WHERE id = ?");
        return $stmt->execute([$id]);
    }

    public function delete($id) {
        $stmt = $this->db->prepare("DELETE FROM utilisateurs WHERE id = ?");
        return $stmt->execute([$id]);
    }

    public function verifyPassword($password, $hash) {
        return password_verify($password, $hash);
    }
}
