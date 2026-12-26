# TP Docker : application PHP/Apache

Mini-application PHP servie par Apache, livrée sous forme d'image Docker en deux versions (`1.0.0` et `1.1.0`).

| Page | Rôle |
|---|---|
| `/` | Accueil, version applicative et nom du conteneur |
| `/info.php` | Informations non sensibles sur l'application |
| `/health.php` | État de santé en JSON, utilisé par le healthcheck |

Images publiées : `coumbaaaa/mon-app-php:1.0.0` et `coumbaaaa/mon-app-php:1.1.0` sur Docker Hub.

## Prérequis

Docker Desktop avec le moteur Linux (WSL 2) et le port 8080 libre. Les commandes sont écrites pour PowerShell.

## Lancer l'application

Le code du dépôt correspond à la version indiquée dans `.env.example`.

```powershell
Copy-Item .env.example .env
docker compose up -d --build
docker compose ps
Invoke-RestMethod http://localhost:8080/health.php
```

Ouvrir ensuite <http://localhost:8080>.

## Lancer une version publiée, sans construire

```powershell
$env:IMAGE_NAME = "coumbaaaa/mon-app-php"
$env:APP_VERSION = "1.0.0"
docker compose pull
docker compose up -d --no-build
```

## Arrêter

```powershell
docker compose down
```

La mise à jour, le rollback, le diagnostic et le nettoyage sont décrits dans [docs/procedure-deploiement.md](docs/procedure-deploiement.md).

## Configuration

| Variable | Rôle | Valeur par défaut |
|---|---|---|
| `IMAGE_NAME` | Nom de l'image | `mon-app-php` |
| `APP_VERSION` | Tag de l'image et version affichée | `1.0.0` |
| `APP_PORT` | Port publié sur Windows | `8080` |

Le projet n'utilise aucun secret. Le fichier `.env` reste local et n'est pas versionné.
