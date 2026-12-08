# Cartelera del curso (`local_cartelera`)

Plugin local para Moodle que proporciona una cartelera por curso (`local/cartelera/index.php?id=IDCURSO`) donde los estudiantes y docentes pueden consultar las tareas (`mod_assign`) visibles para su perfil y los pases programados del curso, registrando además cada acceso ("pase de visita") y limpiando automáticamente las visitas antiguas mediante una tarea programada.

## Novedades en la versión 0.3.0

- **Pases programados y contador diferenciado:** La tabla `local_cartelera_pase` incorpora el campo anulable `titulo` (`VARCHAR(100)`), distinguiendo los pases programados (`titulo IS NOT NULL`) de los pases de visita (`titulo IS NULL`). El contador muestra exclusivamente las visitas.
- **Control de acceso granular (`local/cartelera:manage`):** Nueva capacidad de escritura en contexto de curso (`CONTEXT_COURSE`) asignada a profesorado con edición (`editingteacher`) y gestores (`manager`), que controla tanto la visibilidad del botón «Añadir pase» como el acceso directo a `pase.php`.
- **Formulario con validación en servidor (`\local_cartelera\form\pase_form`):** Implementado con `moodleform`, saneamiento `setType()` en todos los campos y validación que impide registrar dos pases con el mismo título y la misma hora en el mismo curso.
- **Auditoría mediante Events API (`\local_cartelera\event\pase_created`):** Dispara un evento registrado en *Informes → Registros* cada vez que se crea un pase programado.
- **Mantenimiento automático (`\local_cartelera\task\cleanup_visits`):** Tarea programada diaria (03:00) que elimina los pases de visita (`titulo IS NULL`) con más de 30 días de antigüedad sin alterar los pases programados.

## Requisitos y versiones probadas

- **Versión probada:** Moodle 5.3.1+ (Build: 20261124) sobre PHP 8.x y PostgreSQL.
- **Compatibilidad:** Moodle 5.1 o superior (estructura con directorio público en `public/`).

## Instalación completa

1. Clona este repositorio dentro de la carpeta de plugins locales de Moodle:
   ```bash
   git clone [https://github.com/TU_USUARIO_GITHUB/moodle-local_cartelera.git](https://github.com/TU_USUARIO_GITHUB/moodle-local_cartelera.git) /ruta/a/moodle/public/local/cartelera
