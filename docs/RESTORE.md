# Procedimiento de restauración

1. Aprovisionar un entorno limpio y parcheado.
2. Verificar hashes del respaldo.
3. Restaurar archivos propios y uploads validados.
4. Restaurar la base nueva.
5. Regenerar salts y revisar credenciales.
6. Verificar administradores, cron, plugins, tema y ausencia de PHP en uploads.
7. Ejecutar pruebas funcionales y de enlaces antes de habilitar tráfico.

No restaure archivos o tablas desde el respaldo comprometido.
