# Informe de dry-run

Fecha: 2026-07-26

## Entorno

- WordPress: 7.0.2.
- WP-CLI: 2.12.0, PHAR con SHA-256 oficial verificado.
- PHP: 8.4.19.
- MariaDB: 10.4.32.
- Base: nueva y exclusiva; no se usaron credenciales legacy.
- Plugin `standard-core`: activo.
- Tema `standard-school`: activo.
- Plugin oficial `two-factor`: 0.16.0, activo y con checksums verificados.

## Resultado

Comando:

```text
wp standard migrate --bundle=<SANITIZED_MIGRATION_BUNDLE> --dry-run
```

Estado: **PASS**

| Entidad | Total |
|---|---:|
| Contenido | 940 |
| Metadatos | 1.110 |
| Metadatos serializados omitidos | 459 |
| Términos | 32 |
| Relaciones | 865 |
| Menús | 18 |
| Formularios | 1 |
| Multimedia total | 4.790 |
| Multimedia permitida y verificada | 4.785 |
| Opciones | 42 |
| Opciones serializadas omitidas | 2 |

## Comprobación de no mutación

- Posts con `_standard_legacy_id`: 0.
- Opción `standard_migration_id_map`: ausente.
- `--execute`: no invocado.
- Contenido legacy importado: 0.

El dry-run escribió únicamente un log privado de auditoría; no creó contenido ni mapeos.

## Bloqueos

- La cuenta local sustituta `adminweb-clean` existe.
- La contraseña temporal está únicamente en `MIGRACION_STANDARD/migration-private/initial-admin-credentials.txt`.
- El correo actual es un placeholder no enrutable y debe sustituirse.
- Two Factor está activo, pero TOTP aún no fue enrolado.
- El enrolamiento requiere escanear el QR sin compartir la semilla ni los códigos de respaldo.

## Decisión

No ejecutar `--execute` hasta:

1. sustituir el correo temporal;
2. rotar la contraseña inicial;
3. enrolar TOTP y guardar códigos de respaldo fuera del servidor;
4. revisar los 459 metadatos y 2 opciones serializadas omitidas;
5. aprobar expresamente la importación.
