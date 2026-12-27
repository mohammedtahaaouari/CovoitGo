# CovoitGo

Application web de covoiturage développée avec **PHP (MySQLi)**, **MySQL** et **Tailwind CSS**.

## Fonctionnalités
- **Authentification** : inscription, connexion et déconnexion sécurisées (`password_hash`, `password_verify`, `$_SESSION`).
- **Recherche de trajets** : recherche par ville de départ et ville d'arrivée (`$_GET`, `LIKE`, requêtes préparées) avec calcul dynamique des places restantes (`SUM` / `COALESCE`).
- **Gestion des trajets (Conducteur)** : publier, modifier et supprimer ses propres trajets (`my_trips.php`).
- **Réservations** :
  - Réserver des places sur un trajet (impossible de réserver son propre trajet ou plus de places qu'il n'en reste).
  - Consulter **Mes réservations** (passager) et **Réservations reçues** (conducteur).
  - Mettre à jour le statut d'une réservation (`en attente`, `confirmée`, `annulée`).

## Structure du projet
```text
CovoitGo/
├── assets/
├── config/
│   └── db.php
├── pages/
│   ├── footer.php
│   ├── header.php
│   ├── index.php
│   ├── login.php
│   ├── my_trips.php
│   ├── register.php
│   └── reservations.php
├── traitements/
│   ├── add_trip.php
│   ├── book_trip.php
│   ├── delete_trip.php
│   ├── login.php
│   ├── logout.php
│   ├── register.php
│   ├── update_reservation.php
│   └── update_trip.php
├── base.sql
├── CovoitGo.png
├── draw.png
├── .gitignore
└── README.md