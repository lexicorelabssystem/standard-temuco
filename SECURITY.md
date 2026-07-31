# Política de seguridad

## Principios

- El respaldo legacy nunca se ejecuta ni se coloca en el webroot.
- No se importan SQL, usuarios, contraseñas, sesiones, cron ni opciones completas.
- No se permiten importadores web.
- El importador WP-CLI solo consume el bundle sanitizado y verifica sus SHA-256.
- No se descargan medios desde Internet.
- No se importan valores serializados pendientes de revisión.

## Secretos

Nunca confirmar en Git:

- `wp-config.php` o `.env`;
- credenciales MySQL/SMTP;
- salts;
- claves API;
- tokens;
- copias SQL o archivos del incidente.

Rotar todas las credenciales que hayan existido en el sitio comprometido.

## Incidentes

Ante una discrepancia de hash, usuario inesperado, PHP en uploads, cron desconocido o contenido activo:

1. detener la importación;
2. preservar logs;
3. restaurar la base limpia previa;
4. revisar el elemento contra `rejected-content.csv`;
5. no publicar hasta cerrar la investigación.
