<?php
class Logger {
    public static function log($utilisateurId, $action, $details = null) {
        try {
            $db = Database::getInstance()->getConnection();
            $stmt = $db->prepare("INSERT INTO logs (utilisateur_id, action, details, ip) VALUES (?, ?, ?, ?)");
            $stmt->execute([
                $utilisateurId,
                $action,
                $details,
                $_SERVER['REMOTE_ADDR'] ?? null
            ]);
        } catch (Exception $e) {
        }
    }
}
