# Cartelera del curso (`local_cartelera`)

Plugin local para Moodle que proporciona una página por curso (`local/cartelera/index.php?id=IDCURSO`) donde los usuarios autorizados pueden consultar las tareas (`mod_assign`) visibles para su perfil junto con su fecha de entrega, registrando además cada acceso ("pase") en base de datos con marca temporal y hora del día.

## Características principales

- **Listado seguro sin *spoilers*:** Utiliza `get_fast_modinfo()` y comprueba `$cm->uservisible` para mostrar únicamente las tareas visibles al usuario actual, ocultando actividades no publicadas o restringidas.
- **Control de acceso granular:** Define la capacidad `local/cartelera:view` en contexto de curso (`CONTEXT_COURSE`), permitida por defecto a estudiantes, profesorado y gestores.
- **Auditoría de pases en base de datos:** Registra cada apertura en la tabla `local_cartelera_pase` (`id`, `courseid`, `timecreated`, `hora`) con clave foránea hacia `course(id)`.
- **Cumplimiento de privacidad (GDPR):** Implementa `\core_privacy\local\metadata\null_provider`.
- **Soporte multilingüe:** Cadenas completas en inglés (`en`) y español (`es`).

## Requisitos y versiones probadas

- **Versión probada:** Moodle 5.3.1+ (Build: 20261124) sobre PHP 8.x y PostgreSQL.
- **Compatibilidad:** Moodle 5.1 o superior (arquitectura con directorio raíz web en `public/`).

## Instalación

1. Clona o copia el contenido de este repositorio dentro del directorio de plugins locales de tu instalación de Moodle:
   ```bash
   git clone [https://github.com/TU_USUARIO_GITHUB/moodle-local_cartelera.git](https://github.com/TU_USUARIO_GITHUB/moodle-local_cartelera.git) /ruta/a/moodle/public/local/cartelera
