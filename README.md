# Standard WordPress Clean

Proyecto nuevo y aislado para `standard-temuco.cl`.

## Estado

- WordPress oficial 7.0.2, verificado antes de extraer.
- PHP objetivo: 8.4 (mínimo aceptado por el plugin: 8.1).
- Tema propio: `standard-school`.
- Plugin propio: `standard-core`.
- No contiene `wp-config.php`, credenciales, SQL, uploads legacy ni código del sitio comprometido.
- La base de datos debe ser nueva.

## Instalación segura

1. Crear una base MySQL nueva y un usuario nuevo con privilegios limitados a esa base.
2. Copiar `wp-config-sample.php` a `wp-config.php` fuera del control de versiones.
3. Introducir credenciales nuevas y salts nuevos obtenidos por un canal confiable.
4. Añadir las constantes:

   ```php
   define('DISALLOW_FILE_EDIT', true);
   define('FORCE_SSL_ADMIN', true);
   define('WP_AUTO_UPDATE_CORE', 'minor');
   ```

5. Completar la instalación por HTTPS.
6. Crear manualmente el administrador sustituto de `adminweb`, con contraseña nueva y 2FA.
7. Activar `standard-core` y `standard-school`.
8. Instalar solamente plugins necesarios desde fuentes oficiales.

## Migración

No copie el bundle dentro del webroot. Móntelo o colóquelo en una ruta privada y de solo lectura.

```sh
wp standard migrate --bundle=<ruta_privada> --dry-run
wp standard migrate --bundle=<ruta_privada> --execute --author=<id_nuevo>
wp standard migrate --bundle=<ruta_privada> --verify
```

El `--execute` requiere aprobación posterior del informe dry-run.

## Límites actuales

- La portada legacy ID 126 debe reconstruirse manualmente.
- Los metadatos y opciones serializados marcados para revisión no se importan automáticamente.
- Contact Form 7 debe instalarse desde el repositorio oficial antes de importar formularios.
- La configuración de menús debe revisarse después de importar.
