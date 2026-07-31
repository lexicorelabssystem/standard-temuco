# Plan de reversión

## Antes del cambio

- Capturar respaldo cifrado del sitio público y de la base limpia.
- Registrar TTL/DNS, document root y configuración de proxy.
- Definir responsables y criterio de abortar.

## Si falla la importación

1. El importador intenta `ROLLBACK` de la transacción.
2. Restaurar la base limpia previa.
3. Retirar únicamente uploads creados en la ventana, usando el informe de importación.
4. No modificar el legado.

## Si falla la publicación

1. Revertir document root/proxy o DNS conforme al cambio aprobado.
2. Restaurar el respaldo anterior.
3. Revocar credenciales usadas durante el despliegue si hubo exposición.
4. Conservar logs y elaborar un informe de diferencias.
