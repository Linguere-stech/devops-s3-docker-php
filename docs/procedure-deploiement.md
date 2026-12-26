# Procédure de déploiement

Toutes les commandes se lancent dans PowerShell, depuis le dossier du projet.

## 1. Construire et publier une version

Le numéro de version change à chaque modification du code. Un tag déjà publié n'est jamais reconstruit.

```powershell
docker build --build-arg APP_VERSION=1.1.0 -t mon-app-php:1.1.0 .
$DockerUser = "coumbaaaa"
docker tag mon-app-php:1.1.0 "$DockerUser/mon-app-php:1.1.0"
docker login --username $DockerUser
docker push "$DockerUser/mon-app-php:1.1.0"
docker logout
```

Le mot de passe ou le token est saisi de façon interactive, jamais écrit dans un fichier.

## 2. Mettre à jour vers 1.1.0

```powershell
$env:APP_VERSION = "1.1.0"
docker compose up -d --no-build
```

## 3. Vérifier la version exécutée

```powershell
docker compose ps
docker inspect (docker compose ps -q web) --format "{{.Config.Image}} | {{.Image}}"
Invoke-RestMethod http://localhost:8080/health.php
```

La page `/info.php` doit afficher la même version sur les lignes « déclarée au lancement » et « inscrite dans l'image ».

## 4. Revenir à 1.0.0 (rollback)

```powershell
$env:APP_VERSION = "1.0.0"
docker compose up -d --no-build
```

Refaire ensuite les vérifications de l'étape 3. L'option `--no-build` est importante : avec `--build`, Compose reconstruirait le tag `1.0.0` à partir du code actuel et la version stable serait perdue.

## 5. Diagnostiquer

| Symptôme | Commande ou action |
|---|---|
| Le service ne répond pas | `docker compose ps`, puis `docker compose logs --tail 30 web` |
| État `unhealthy` | `docker inspect (docker compose ps -q web) --format "{{json .State.Health}}"` |
| `port is already allocated` | `$env:APP_PORT = "8081"`, puis relancer Compose |
| `Cannot connect to the Docker daemon` | Démarrer Docker Desktop, puis `docker context ls` |
| Mauvaise version affichée | `docker compose config` pour voir la configuration résolue |

## 6. Nettoyer

```powershell
docker compose down
docker image rm mon-app-php:1.1.0 mon-app-php:1.0.0
Remove-Item Env:APP_VERSION, Env:APP_PORT, Env:IMAGE_NAME -ErrorAction SilentlyContinue
docker system df
```

Ne pas lancer `docker system prune -a` ni `docker volume prune` sans vérifier les autres ressources du poste.
