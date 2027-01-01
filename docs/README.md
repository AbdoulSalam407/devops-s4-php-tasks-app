# PHP Tasks App — Gestionnaire de Tâches DevOps
## Abdoul Salam DIALLO — Projet S4

Application web CRUD de gestion de tâches développée en PHP/Apache avec MySQL, déployée avec Kubernetes, Helm, Terraform, Ansible et Fly.io.

---

## Prérequis

- Docker Desktop avec WSL 2
- Minikube
- kubectl
- Helm
- Terraform
- Ansible (Ubuntu WSL)
- Compte Docker Hub
- Compte Fly.io

---

## Lancement rapide (Docker Compose)

```powershell
Copy-Item .env.example .env
docker compose up -d --build
```

Ouvrir : http://localhost:8080

---

## Déploiement Kubernetes local

```powershell
# 1. Démarrer Minikube
minikube start --driver=docker --cpus=2 --memory=4096

# 2. Terraform — provisionner namespaces + ConfigMap + Secret
Set-Location terraform
terraform init
terraform apply -auto-approve
Set-Location ..

# 3. Déployer MySQL et l app
kubectl apply -f k8s/mysql-pvc.yaml
kubectl apply -f k8s/mysql-deployment.yaml
kubectl apply -f k8s/mysql-service.yaml
kubectl apply -f k8s/deployment.yaml
kubectl apply -f k8s/service.yaml

# 4. Accéder à l application
kubectl port-forward service/php-tasks-service 8080:80 -n devops-s4-php
```

Ouvrir : http://localhost:8080

---

## Déploiement avec Ansible (Ubuntu WSL)

```bash
wsl -d Ubuntu
cd /mnt/c/Users/DELL/Desktop/devops/devops-s4-php-project/ansible
ansible-playbook -i inventory.ini playbook-deploy.yml -v
```

---

## Déploiement avec Helm

```powershell
helm upgrade --install php-tasks-release helm/php-app -n devops-s4-php --create-namespace
helm list -n devops-s4-php
```

---

## Endpoints

| URL | Description |
|-----|-------------|
| `/` | Liste des tâches |
| `/create.php` | Créer une tâche |
| `/edit.php?id=X` | Modifier une tâche |
| `/delete.php?id=X` | Supprimer une tâche |
| `/api.php` | API REST JSON |
| `/health.php` | Healthcheck |
| `/info.php` | Infos système |

---

## API REST

```bash
# Lister toutes les tâches
GET /api.php

# Créer une tâche
POST /api.php
{"title":"Ma tâche","description":"...","status":"todo","priority":"high"}

# Modifier une tâche
PUT /api.php?id=1
{"status":"done"}

# Supprimer une tâche
DELETE /api.php?id=1
```

---

## Application en ligne

🔗 https://php-tasks-app.fly.dev

---

*Abdoul Salam DIALLO — DevOps S4 — D-CLIC / OIF 2027*
