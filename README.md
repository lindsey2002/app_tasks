# App Tasks API — Version 1.0

API REST développée avec **Laravel** dédiée à la gestion de tâches personnelles, incluant la catégorisation, le suivi de la capacité journalière et la détection de surcharge de travail.

> **Note d'évolution :** Cette version (`v1`) constitue le premier prototype fonctionnel de l'API (centré sur les tâches et la charge journalière). Le projet évolue désormais vers une **v2** orientée prise de notes avancée (type Samsung Notes) avec arborescence récursive de dossiers, notes multi-pages, pièces jointes multimédias et corbeille auto-purgée.

---

## Fonctionnalités (v1)

* **Authentification :** Inscription et connexion utilisateur sécurisées via Laravel Sanctum.
* **Gestion des Catégories :** Création, modification, consultation et suppression des catégories de tâches.
* **Gestion des Tâches :** CRUD complet des tâches associées à une catégorie et une date d'échéance.
* **Capacité Journalière & Charge :**
  * Définition d'une capacité maximale journalière par utilisateur.
  * Calcul automatique du bilan de charge quotidien.
  * Déclenchement d'une alerte en cas de dépassement de la capacité journalière (surcharge).

---

## Stack Technique

* **Framework :** Laravel (PHP 8.x)
* **Base de données :** MySQL / SQLite
* **Authentification :** Laravel Sanctum
* **Tests automatisés :** Pest PHP

---

## Installation en local

1. **Cloner le dépôt :**
   ```bash
   git clone https://github.com/lindsey2002/app_tasks.git/app_tasks.git
   cd app_tasks