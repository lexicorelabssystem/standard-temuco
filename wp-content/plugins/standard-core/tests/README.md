# Pruebas de Standard Core

La primera barrera es sintáctica:

```sh
find wp-content/plugins/standard-core -name '*.php' -print0 | xargs -0 -n1 php -l
```

Las pruebas de integración deben ejecutarse en una base WordPress desechable y nueva:

1. Activar `standard-core`.
2. Ejecutar `wp standard migrate --bundle=<ruta> --dry-run`.
3. Confirmar que no cambien las tablas de contenido.
4. Crear un respaldo de la base limpia.
5. Ejecutar con `--execute --author=<id_nuevo>` solo tras aprobación.
6. Ejecutar `--verify` y comparar los informes.

Nunca conecte estas pruebas a la base legacy ni a producción.
