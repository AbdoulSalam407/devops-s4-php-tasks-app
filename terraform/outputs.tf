output "namespace_app" {
  value       = kubernetes_namespace_v1.app.metadata[0].name
  description = "Namespace principal créé"
}

output "namespace_staging" {
  value       = kubernetes_namespace_v1.staging.metadata[0].name
  description = "Namespace staging créé"
}

output "configmap_name" {
  value       = kubernetes_config_map_v1.php_config.metadata[0].name
  description = "ConfigMap créée"
}

output "secret_name" {
  value       = kubernetes_secret_v1.db_secret.metadata[0].name
  description = "Secret créé"
}
