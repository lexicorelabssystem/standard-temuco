# Procedimiento de respaldo

1. Poner el sitio en una ventana controlada de mantenimiento.
2. Exportar la base nueva con una cuenta sin privilegio `FILE`.
3. Respaldar `wp-content/uploads` y los archivos propios.
4. Excluir cachés, logs, sesiones y secretos expuestos.
5. Cifrar el respaldo y almacenarlo fuera del servidor.
6. Registrar fecha, versión de WordPress y SHA-256.
7. Probar restauración periódicamente en un entorno aislado.

Nunca mezcle el respaldo limpio con `LEGACY_ROOT`.
