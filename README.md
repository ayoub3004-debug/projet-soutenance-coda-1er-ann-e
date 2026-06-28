# App Gestion Parking — MVC PHP

## Installation

1. Copie le dossier `parking` dans `C:/xampp/htdocs/`
2. Lance XAMPP (Apache + MySQL)
3. Ouvre phpMyAdmin → Importer → sélectionne `database.sql` → Exécuter
4. Ouvre `http://localhost/parking/public/index.php`

## Comptes de démo
- Admin : admin@parking.fr / password
- User  : jean@example.fr / password

## Architecture MVC
```
parking/
├── config/         → Configuration BDD
├── core/           → Database, Auth, Logger
├── app/
│   ├── controllers/ → AuthController, AdminController, ReservationController, PaiementController, UserController
│   ├── models/      → UtilisateurModel, PlaceModel, ReservationModel, PaiementModel, NotificationModel
│   └── views/       → Toutes les vues HTML/PHP
├── public/
│   ├── index.php   → Routeur principal
│   ├── css/        → Styles
│   └── js/         → JavaScript
└── database.sql    → Schéma + données de démo
```

## Fonctionnalités
- Authentification (inscription, connexion, déconnexion)
- Gestion des places (CRUD admin)
- Réservation avec vérification disponibilité en temps réel
- Calcul automatique du montant selon tarifs (heure/nuit/week-end)
- Paiement simulé (carte/PayPal)
- Notifications in-app
- Tableau de bord utilisateur et admin
- Gestion des utilisateurs (activation/désactivation/suppression)
- Logs de toutes les actions
- Responsive mobile
