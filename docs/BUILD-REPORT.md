# Informe de construcciÃ³n

Fecha: 2026-07-26

## WordPress

- VersiÃ³n: 7.0.2.
- Fuente: `https://wordpress.org/wordpress-7.0.2.zip`.
- SHA-1 oficial verificado: `0dc8f6bd325a0565c3fa4975de8ed1683a4f5cb3`.
- Entradas del ZIP inspeccionadas: 4.401.
- Path traversal o symlinks detectados: 0.
- `wp-admin` coincide con la extracciÃ³n verificada.
- `wp-includes` coincide con la extracciÃ³n verificada.
- Archivos raÃ­z modificados: 0.

## CÃ³digo propio

- Plugin: `standard-core` 1.0.0.
- Tema: `standard-school` 1.0.0.
- Archivos PHP propios comprobados: 27.
- Errores de sintaxis PHP: 0.
- Referencias a rutas/base legacy: 0.
- Llamadas a `eval`, `shell_exec`, `passthru` o `proc_open`: 0.

## Estado de seguridad

- `wp-config.php`: creado con secretos nuevos y excluido de Git.
- Base de datos: nueva, exclusiva y conectada mediante usuario nuevo.
- WP-CLI: 2.12.0 verificado mediante SHA-256 oficial.
- Cuenta local sustituta: dminweb-clean; correo y contraseña inicial requieren rotación.
- Two Factor: 0.16.0 oficial, activo y con checksums válidos.
- TOTP: pendiente de enrolamiento interactivo.
- Bundle: no copiado al webroot.
- ImportaciÃ³n: no ejecutada.
- DNS/sitio pÃºblico: sin cambios.

## Bloqueos pendientes

- Sustituir el correo placeholder de dminweb-clean.
- Rotar la contraseña temporal.
- Enrolar TOTP y guardar códigos de respaldo fuera del servidor.
- Revisar 459 metadatos y 2 opciones serializadas omitidas.
- --execute requiere una aprobación posterior independiente.
