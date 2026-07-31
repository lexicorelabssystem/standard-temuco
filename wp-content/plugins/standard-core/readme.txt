=== Standard Core ===
Contributors: standard-temuco
Requires at least: 7.0
Requires PHP: 8.1
Stable tag: 1.0.0
License: GPLv2 or later

Funcionalidad institucional y migración segura para Escuela Standard.

== Security ==

* No contiene importador web.
* La migración solo se registra cuando WP-CLI está activo.
* No descarga medios remotos.
* Valida el manifiesto, rutas y SHA-256.
* Omite metadatos y opciones serializados que requieren revisión.
* Nunca importa contraseñas, sesiones ni cron del legado.

== WP-CLI ==

wp standard migrate --bundle=<ruta> --dry-run
wp standard migrate --bundle=<ruta> --execute --author=<id_nuevo>
wp standard migrate --bundle=<ruta> --verify

La ejecución exige una cuenta nueva existente. Nunca use un ID o contraseña recuperados del legado.

== Rollback ==

La operación usa una transacción cuando las tablas lo permiten. Antes de ejecutar, genere un respaldo de la base
limpia. Si una verificación posterior falla, restaure ese respaldo y vacíe únicamente los uploads creados durante
la ventana de importación conforme al procedimiento documentado.
