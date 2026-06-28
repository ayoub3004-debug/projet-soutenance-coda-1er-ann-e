<?php
class UserController {
    private $reservationModel;
    private $notifModel;
    private $userModel;

    public function __construct() {
        $this->reservationModel = new ReservationModel();
        $this->notifModel = new NotificationModel();
        $this->userModel = new UtilisateurModel();
    }

    public function dashboard() {
        Auth::requireLogin();
        $user = Auth::getUser();
        if (Auth::isAdmin()) {
            $adminCtrl = new AdminController();
            $adminCtrl->dashboard();
            return;
        }
        $reservations = $this->reservationModel->getByUtilisateur($user['id']);
        $prochaines = $this->reservationModel->getProchaines($user['id']);
        $notifications = $this->notifModel->getByUtilisateur($user['id']);
        $nbNonLues = $this->notifModel->getNonLues($user['id']);
        require_once __DIR__ . '/../views/user/dashboard.php';
    }

    public function profil() {
        Auth::requireLogin();
        $user = Auth::getUser();
        $userComplet = $this->userModel->findById($user['id']);
        $errors = [];
        $success = false;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $action = $_POST['action'] ?? '';
            if ($action === 'profil') {
                $nom = trim($_POST['nom'] ?? '');
                $email = trim($_POST['email'] ?? '');
                $telephone = trim($_POST['telephone'] ?? '');
                if (empty($nom) || empty($email)) {
                    $errors[] = 'Nom et email requis.';
                } else {
                    $this->userModel->update($user['id'], $nom, $email, $telephone);
                    $_SESSION['nom'] = $nom;
                    $_SESSION['email'] = $email;
                    Logger::log($user['id'], 'Profil mis à jour');
                    $success = true;
                    $userComplet = $this->userModel->findById($user['id']);
                }
            } elseif ($action === 'password') {
                $ancien = $_POST['ancien_password'] ?? '';
                $nouveau = $_POST['nouveau_password'] ?? '';
                $confirm = $_POST['confirm_password'] ?? '';
                if (!$this->userModel->verifyPassword($ancien, $userComplet['mot_de_passe'])) {
                    $errors[] = 'Ancien mot de passe incorrect.';
                } elseif (strlen($nouveau) < 6) {
                    $errors[] = 'Nouveau mot de passe minimum 6 caractères.';
                } elseif ($nouveau !== $confirm) {
                    $errors[] = 'Les mots de passe ne correspondent pas.';
                } else {
                    $this->userModel->updatePassword($user['id'], $nouveau);
                    Logger::log($user['id'], 'Mot de passe modifié');
                    $success = true;
                }
            }
        }
        require_once __DIR__ . '/../views/user/profil.php';
    }

    public function notifications() {
        Auth::requireLogin();
        $user = Auth::getUser();
        $this->notifModel->marquerLues($user['id']);
        $notifications = $this->notifModel->getByUtilisateur($user['id'], 50);
        require_once __DIR__ . '/../views/user/notifications.php';
    }
}
