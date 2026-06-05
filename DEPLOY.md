# BudgetFlow — Guide de Déploiement Docker

## Prérequis
- [Docker Desktop](https://www.docker.com/products/docker-desktop/) installé et lancé
- [Docker Compose](https://docs.docker.com/compose/) (inclus dans Docker Desktop)

---

## Lancement en 3 étapes

### 1. Placer les fichiers
Décompressez le projet et assurez-vous que `docker-compose.yml` est bien à la racine du dossier `pfa2/`.

```
pfa2/
├── docker-compose.yml   ← ici
├── Dockerfile
├── index.php
├── config/
├── sql/
└── ...
```

### 2. Démarrer les conteneurs

Ouvrez un terminal dans le dossier `pfa2/` puis lancez :

```bash
docker-compose up -d --build
```

> ⏳ La première fois, Docker télécharge les images et build le projet (~2-3 min).

### 3. Créer le compte administrateur

Une fois les conteneurs démarrés, ouvrez dans votre navigateur :

```
http://localhost:8080/setup.php
```

Suivez les instructions pour créer le compte admin.
**Supprimez ensuite `setup.php`** pour la sécurité (ou accédez à http://localhost:8080/setup.php?delete=1).

---

## Accès aux services

| Service       | URL                          | Identifiants             |
|---------------|------------------------------|--------------------------|
| Application   | http://localhost:8080        | (créés via setup.php)    |
| phpMyAdmin    | http://localhost:8081        | root / root_secret       |

---

## Commandes utiles

```bash
# Voir les logs en temps réel
docker-compose logs -f

# Arrêter les conteneurs
docker-compose down

# Arrêter ET supprimer la base de données (reset complet)
docker-compose down -v

# Redémarrer après modification du code
docker-compose up -d --build
```

---

## Variables d'environnement

Configurées dans `docker-compose.yml` :

| Variable    | Valeur par défaut  |
|-------------|-------------------|
| DB_HOST     | db                |
| DB_NAME     | budgetflow        |
| DB_USER     | budgetflow_user   |
| DB_PASS     | budgetflow_pass   |

---

## Structure des conteneurs

```
budgetflow_app       → PHP 8.2 + Apache (port 8080)
budgetflow_db        → MySQL 8.0 (interne)
budgetflow_phpmyadmin → phpMyAdmin (port 8081)
```
