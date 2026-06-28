<?php
class AuthController {
    private $model;

    public function __construct() {
        $this->model = new UtilisateurModel();
    }

    public function showLogin() {
        if (Auth::isLoggedIn()) {
            header('Location: ' . BASE_URL . 'index.php?page=dashboard');
            exit;
        }
        require_once __DIR__ . '/../views/auth/login.php';
    }

    public function login() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->showLogin();
            return;
        }

        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        $errors = [];

        if (empty($email)) $errors[] = 'Email requis.';
        if (empty($password)) $errors[] = 'Mot de passe requis.';

        if (empty($errors)) {
            $user = $this->model->findByEmail($email);
            if ($user && $this->model->verifyPassword($password, $user['mot_de_passe'])) {
                if (!$user['actif']) {
                    $errors[] = 'Votre compte est désactivé. Contactez l\'administrateur.';
                } else {
                    Auth::login($user);
                    Logger::log($user['id'], 'Connexion', 'Connexion réussie');
                    $notif = new NotificationModel();
                    $notif->create($user['id'], 'Connexion réussie depuis ' . ($_SERVER['REMOTE_ADDR'] ?? 'IP inconnue'), 'reservation');
                    header('Location: ' . BASE_URL . 'index.php?page=dashboard');
                    exit;
                }
            } else {
                $errors[] = 'Email ou mot de passe incorrect.';
                Logger::log(null, 'Tentative connexion échouée', 'Email: ' . $email);
            }
        }

        require_once __DIR__ . '/../views/auth/login.php';
    }

    public function showRegister() {
        if (Auth::isLoggedIn()) {
            header('Location: ' . BASE_URL . 'index.php?page=dashboard');
            exit;
        }
        require_once __DIR__ . '/../views/auth/register.php';
    }

    public function register() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->showRegister();
            return;
        }

        $nom = trim($_POST['nom'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $telephone = trim($_POST['telephone'] ?? '');
        $password = $_POST['password'] ?? '';
        $confirm = $_POST['confirm_password'] ?? '';
        $errors = [];

        if (empty($nom)) $errors[] = 'Nom requis.';
        if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Email invalide.';
        if (strlen($password) < 6) $errors[] = 'Mot de passe minimum 6 caractères.';
        if ($password !== $confirm) $errors[] = 'Les mots de passe ne correspondent pas.';
        if ($this->model->findByEmail($email)) $errors[] = 'Cet email est déjà utilisé.';

        if (empty($errors)) {
            $id = $this->model->create($nom, $email, $telephone, $password);
            Logger::log($id, 'Inscription', 'Nouveau compte créé');
            $notif = new NotificationModel();
            $notif->create($id, 'Bienvenue sur GestionParking ! Votre compte a été créé avec succès.', 'reservation');
            header('Location: ' . BASE_URL . 'index.php?page=login&success=1');
            exit;
        }

        require_once __DIR__ . '/../views/auth/register.php';
    }

    public function logout() {
        Logger::log($_SESSION['user_id'] ?? null, 'Déconnexion');
        Auth::logout();
    }
}
