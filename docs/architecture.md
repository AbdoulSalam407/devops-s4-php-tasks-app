# Architecture Technique — Gestionnaire de Tâches DevOps
## Abdoul Salam DIALLO — Projet S4

---

## 1. Présentation du projet

Application web de gestion de tâches (CRUD) développée en PHP/Apache avec une base de données MySQL. Le projet intègre l'ensemble de la chaîne DevOps moderne : conteneurisation Docker, orchestration Kubernetes, packaging Helm, Infrastructure as Code avec Terraform et Ansible, pipeline CI/CD GitHub Actions et déploiement cloud sur Fly.io.

---

## 2. Stack technique

| Couche | Technologie | Version |
|--------|-------------|---------|
| Langage | PHP | 8.2 |
| Serveur web | Apache | 2.4 |
| Base de données | MySQL | 8.0 |
| Conteneurisation | Docker | 27.x |
| Orchestration | Kubernetes (Minikube) | 1.37 |
| Package manager K8s | Helm | 4.x |
| IaC Provisioning | Terraform | 1.17 |
| IaC Configuration | Ansible | 2.20 |
| CI/CD | GitHub Actions | - |
| Déploiement cloud | Fly.io | - |
| Registry | Docker Hub | - |
| Versionning | Git / GitHub | - |

---

## 3. Architecture globale

```
┌─────────────────────────────────────────────────────────────┐
│                     DÉVELOPPEUR                             │
│                                                             │
│  VS Code → git push origin main                            │
└──────────────────────────┬──────────────────────────────────┘
                           │
                           ▼
┌─────────────────────────────────────────────────────────────┐
│                   GITHUB ACTIONS (CI/CD)                    │
│                                                             │
│  1. Checkout du code                                        │
│  2. Build image Docker                                      │
│  3. Push sur Docker Hub                                     │
│  4. Deploy sur Fly.io (production)                         │
└──────────────┬──────────────────────────────────────────────┘
               │
       ┌───────┴───────┐
       │               │
       ▼               ▼
┌──────────────┐ ┌─────────────────┐
│  DOCKER HUB  │ │    FLY.IO       │
│              │ │  (Production)   │
│  abdoulsalam │ │                 │
│  742/php-app │ │  php-tasks-app  │
│  :latest     │ │  .fly.dev       │
│  :v1.0.0     │ │                 │
└──────────────┘ └─────────────────┘
       │
       ▼
┌─────────────────────────────────────────────────────────────┐
│              KUBERNETES LOCAL (Minikube)                    │
│                                                             │
│  Namespace: devops-s4-php                                  │
│                                                             │
│  ┌─────────────┐    ┌─────────────┐    ┌───────────────┐  │
│  │  Deployment │    │   Service   │    │  ConfigMap    │  │
│  │  php-app    │    │  php-svc    │    │  php-config   │  │
│  │  replicas:3 │    │  ClusterIP  │    │               │  │
│  └──────┬──────┘    └──────┬──────┘    └───────────────┘  │
│         │                  │                               │
│  ┌──────▼──────┐           │           ┌───────────────┐  │
│  │   Pod 1     │◄──────────┘           │    Secret     │  │
│  │   Pod 2     │                       │  db-secret    │  │
│  │   Pod 3     │                       │               │  │
│  └──────┬──────┘                       └───────────────┘  │
│         │                                                   │
│  ┌──────▼──────┐                                           │
│  │  Deployment │                                           │
│  │   mysql     │                                           │
│  │  replicas:1 │                                           │
│  └──────┬──────┘                                           │
│         │                                                   │
│  ┌──────▼──────┐                                           │
│  │   PVC       │                                           │
│  │  mysql-data │                                           │
│  └─────────────┘                                           │
└─────────────────────────────────────────────────────────────┘
       │
       ▼
┌─────────────────────────────────────────────────────────────┐
│                      HELM                                   │
│                                                             │
│  Chart: php-tasks-app                                      │
│  Release: php-tasks-release                                │
│  Valeurs: values.yaml                                      │
│                                                             │
│  helm upgrade --install php-tasks-release helm/php-app    │
└─────────────────────────────────────────────────────────────┘
       │
       ▼
┌─────────────────────────────────────────────────────────────┐
│                    TERRAFORM (IaC)                          │
│                                                             │
│  Ressources provisionnées :                                │
│  - Namespace devops-s4-php                                 │
│  - Namespace devops-s4-php-staging                         │
│  - ConfigMap php-config                                    │
│  - Secret db-secret                                        │
└─────────────────────────────────────────────────────────────┘
       │
       ▼
┌─────────────────────────────────────────────────────────────┐
│                    ANSIBLE (Configuration)                  │
│                                                             │
│  Playbooks :                                               │
│  - playbook-deploy.yml    → déployer l app                │
│  - playbook-scale.yml     → scaler les pods               │
│  - playbook-rollback.yml  → rollback                      │
│  - playbook-db.yml        → configurer MySQL              │
│  - playbook-cleanup.yml   → nettoyer                      │
└─────────────────────────────────────────────────────────────┘
```

---

## 4. Architecture de l application PHP

```
┌─────────────────────────────────────────────────────────────┐
│                    APPLICATION PHP                          │
│                                                             │
│  /                 → index.php    (liste des tâches)       │
│  /create           → create.php   (créer une tâche)        │
│  /edit?id=X        → edit.php     (modifier une tâche)     │
│  /delete?id=X      → delete.php   (supprimer une tâche)    │
│  /api/tasks        → api.php      (API REST JSON)          │
│  /health           → health.php   (healthcheck)            │
│  /info             → info.php     (infos système)          │
│                                                             │
│  ┌─────────────┐         ┌─────────────────────────┐      │
│  │   index.php │         │      Database.php        │      │
│  │   create.php│◄───────►│   (classe connexion DB)  │      │
│  │   edit.php  │         │                          │      │
│  │   delete.php│         └────────────┬────────────┘      │
│  └─────────────┘                      │                    │
│                                        ▼                    │
│                              ┌─────────────────┐           │
│                              │   MySQL 8.0     │           │
│                              │   tasks DB      │           │
│                              └─────────────────┘           │
└─────────────────────────────────────────────────────────────┘
```

---

## 5. Schéma de la base de données

```sql
DATABASE: tasks_db

TABLE: tasks
┌────────────────────────────────────────────────┐
│  id          INT AUTO_INCREMENT PRIMARY KEY     │
│  title       VARCHAR(255) NOT NULL              │
│  description TEXT                               │
│  status      ENUM('todo','in_progress','done')  │
│  priority    ENUM('low','medium','high')        │
│  created_at  TIMESTAMP DEFAULT NOW()            │
│  updated_at  TIMESTAMP DEFAULT NOW()            │
└────────────────────────────────────────────────┘
```

---

## 6. Pipeline CI/CD

```
┌──────────┐    ┌──────────┐    ┌──────────┐    ┌──────────┐
│  git     │    │  GitHub  │    │  Docker  │    │  Fly.io  │
│  push    │───►│  Actions │───►│  Hub     │───►│  Deploy  │
│  main    │    │  Build   │    │  Push    │    │          │
└──────────┘    └──────────┘    └──────────┘    └──────────┘

Étapes GitHub Actions :
1. actions/checkout@v4
2. docker/login-action@v3       → Docker Hub
3. docker/build-push-action@v5  → Build + Push image
4. superfly/flyctl-actions       → Deploy Fly.io
```

---

## 7. Flux de déploiement local (Kubernetes)

```
┌─────────────┐
│  terraform  │  → Provisionne namespaces + ConfigMap + Secret
│  apply      │
└──────┬──────┘
       │
       ▼
┌─────────────┐
│  helm       │  → Package et déploie l app + MySQL
│  install    │
└──────┬──────┘
       │
       ▼
┌─────────────┐
│  ansible    │  → Configure + vérifie + scale
│  playbook   │
└──────┬──────┘
       │
       ▼
┌─────────────┐
│  kubectl    │  → port-forward → http://localhost:8080
│  port-fwd   │
└─────────────┘
```

---

## 8. Environnements

| Environnement | Outil | URL |
|--------------|-------|-----|
| Local (dev) | Docker Compose | http://localhost:8080 |
| Staging (K8s) | Minikube + Helm | http://localhost:8080 (port-forward) |
| Production | Fly.io | https://php-tasks-app.fly.dev |

---

## 9. Sécurité

- Aucun secret dans le code source
- Variables d'environnement via Kubernetes Secrets
- Secrets GitHub Actions pour Docker Hub et Fly.io
- `.dockerignore` pour exclure les fichiers sensibles
- `.env` non versionné (`.gitignore`)

---

## 10. Structure des fichiers

```
devops-s4-php-project/
├── app/
│   ├── index.php          → Liste des tâches
│   ├── create.php         → Créer une tâche
│   ├── edit.php           → Modifier une tâche
│   ├── delete.php         → Supprimer une tâche
│   ├── api.php            → API REST JSON
│   ├── health.php         → Healthcheck
│   ├── info.php           → Infos système
│   ├── Database.php       → Classe connexion MySQL
│   └── style.css          → Styles CSS
├── Dockerfile             → Image PHP/Apache
├── .dockerignore
├── .env.example
├── compose.yaml           → Docker Compose local
├── fly.toml               → Config Fly.io
├── k8s/
│   ├── namespace.yaml
│   ├── deployment.yaml
│   ├── service.yaml
│   ├── configmap.yaml
│   ├── secret.yaml
│   ├── mysql-deployment.yaml
│   ├── mysql-service.yaml
│   └── mysql-pvc.yaml
├── helm/
│   └── php-app/
│       ├── Chart.yaml
│       ├── values.yaml
│       └── templates/
├── terraform/
│   ├── main.tf
│   ├── variables.tf
│   └── outputs.tf
├── ansible/
│   ├── inventory.ini
│   ├── group_vars/all.yml
│   ├── playbook-deploy.yml
│   ├── playbook-scale.yml
│   ├── playbook-rollback.yml
│   ├── playbook-db.yml
│   └── playbook-cleanup.yml
├── .github/
│   └── workflows/
│       └── deploy.yml
├── docs/
│   ├── architecture.md    → Ce fichier
│   ├── README.md
│   └── procedure-deploiement.md
└── preuves/
```

---

*Document rédigé par Abdoul Salam DIALLO — DevOps S4 — D-CLIC / OIF 2027*
