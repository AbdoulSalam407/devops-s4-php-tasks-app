terraform {
  required_providers {
    kubernetes = {
      source  = "hashicorp/kubernetes"
      version = "~> 2.0"
    }
  }
}

provider "kubernetes" {
  config_path    = "~/.kube/config"
  config_context = "minikube"
}

# Namespace principal
resource "kubernetes_namespace_v1" "app" {
  metadata {
    name = var.namespace_app
    labels = {
      managed-by = "terraform"
      formation  = "devops"
      projet     = "php-tasks"
    }
  }
}

# Namespace staging
resource "kubernetes_namespace_v1" "staging" {
  metadata {
    name = var.namespace_staging
    labels = {
      managed-by  = "terraform"
      environment = "staging"
    }
  }
}

# ConfigMap
resource "kubernetes_config_map_v1" "php_config" {
  metadata {
    name      = "php-config"
    namespace = kubernetes_namespace_v1.app.metadata[0].name
  }

  data = {
    APP_VERSION = var.app_version
    DB_HOST     = "mysql-service"
    DB_PORT     = "3306"
    DB_NAME     = var.db_name
    DB_USER     = var.db_user
  }
}

# Secret
resource "kubernetes_secret_v1" "db_secret" {
  metadata {
    name      = "db-secret"
    namespace = kubernetes_namespace_v1.app.metadata[0].name
  }

  data = {
    DB_PASSWORD      = "tasks_pass"
    DB_ROOT_PASSWORD = "root_pass"
  }

  type = "Opaque"
}
