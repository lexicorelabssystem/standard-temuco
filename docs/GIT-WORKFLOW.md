# Flujo ordenado de Git

## Que queda versionado

- WordPress y el codigo propio `standard-school` y `standard-core`.
- Configuracion publica en `database/site-options.jsonl`.
- Contenido actual en `database/content-current.sql`.
- Inventario de 460 adjuntos en `database/media-manifest.tsv`.
- Documentacion tecnica y de seguridad.

## Que nunca debe subirse

- `wp-config.php`, `.env`, contrasenas, salts o tokens.
- Tablas `std_users` y `std_usermeta`.
- Logs, sesiones, temporales o respaldos privados.
- `wp-content/uploads`: pesa aproximadamente 2,29 GB y se respalda aparte.
- Informes o datos con publicaciones rechazadas o infectadas.

## Antes de cada commit

1. Iniciar Apache y MySQL en XAMPP.
2. Ejecutar `powershell -ExecutionPolicy Bypass -File tools/export-content-snapshot.ps1`.
3. Revisar `git status -sb`, `git diff --stat` y `git diff`.
4. Probar portada, Noticias, Contacto y al menos una pagina interior.
5. Confirmar que no aparecen `wp-config.php`, uploads, logs ni credenciales.
6. Crear un commit pequeno y descriptivo.

## Restauracion

1. Crear una base y un usuario MySQL exclusivos.
2. Crear un `wp-config.php` local no versionado.
3. Importar `database/content-current.sql`.
4. Aplicar `database/site-options.jsonl`.
5. Restaurar uploads desde el respaldo privado y comprobar `database/media-manifest.tsv`.
6. Crear un administrador nuevo; nunca se restauran usuarios ni sesiones.
7. Guardar enlaces permanentes y probar el sitio.

## Sanitizacion

El snapshot contiene 9 noticias escolares verificadas. Se eliminaron definitivamente 417 registros contaminados: 414 publicaciones y 3 borradores, junto con 417 relaciones asociadas.
