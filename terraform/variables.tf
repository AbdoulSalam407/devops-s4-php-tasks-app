variable "namespace_app" {
  type        = string
  default     = "devops-s4-php"
  description = "Namespace principal de l application"
}

variable "namespace_staging" {
  type        = string
  default     = "devops-s4-php-staging"
  description = "Namespace de staging"
}

variable "app_version" {
  type        = string
  default     = "1.0.0"
  description = "Version de l application"
}

variable "db_name" {
  type        = string
  default     = "tasks_db"
  description = "Nom de la base de données"
}

variable "db_user" {
  type        = string
  default     = "tasks_user"
  description = "Utilisateur de la base de données"
}
