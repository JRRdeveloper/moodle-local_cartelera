# Cartelera del curso (`local_cartelera`)

![Moodle Plugin CI](https://github.com/JRRdeveloper/moodle-local_cartelera/actions/workflows/ci.yml/badge.svg?branch=main)

Plugin local para Moodle que proporciona una cartelera por curso (`local/cartelera/index.php?id=IDCURSO`) donde los estudiantes y docentes pueden consultar las tareas (`mod_assign`) visibles para su perfil y los pases programados del curso, registrando además cada acceso ("pase de visita"), limpiando automáticamente las visitas antiguas y exponiendo los pases mediante un servicio web REST.

## Novedades en la versión 1.0.0 (`MATURITY_STABLE`)

- **Versión estable:** Publicación oficial `1.0.0` (`MATURITY_STABLE`) documentada en `CHANGES.md`.
- **Tests automatizados (PHPUnit):** Batería de pruebas cubriendo el servicio web externo, la tarea programada `cleanup_visits` y el evento `pase_created`.
- **Integración continua (CI):** Workflow en GitHub Actions con `moodlehq/moodle-plugin-ci` (`phplint`, `phpcs`, `phpdoc`, `validate`, `savepoints`, `mustache` y `phpunit`).
- **Cumplimiento de estándares Moodle:** Validación de código (`moodle-cs`), cabeceras PHPDoc, orden alfabético en `lang/{en,es}/local_cartelera.php` y coherencia del esquema XMLDB.

## Funcionalidades principales

- **Servicio web externo (`local_cartelera_get_pases`):** Declarado en `db/services.php` e implementado en `classes/external/get_pases.php` (`\core_external\external_api`). Devuelve en JSON/XML los pases programados (`id`, `hora`, `titulo`) de un curso ordenados por hora, validando parámetros (`validate_parameters()`), contexto de matrícula (`validate_context()`) y la capacidad `local/cartelera:view`.
- **Plantillas Mustache (`templates/`):** Separación entre lógica y presentación mediante `templates/cartelera.mustache` y el partial reutilizable `templates/pases_lista.mustache`, con documentación `@template`, cadenas internacionalizadas (`{{#str}}`) y prevención de XSS.
- **Output API (`\local_cartelera\output\cartelera`):** Clase `renderable` y `templatable` en `classes/output/cartelera.php` que prepara los datos escalares y sanea los títulos con `format_string()` antes de renderizar la vista en `index.php` con `$OUTPUT->render()`.
- **Tarea programada (`cleanup_visits`):** Limpieza automática de los pases de visita antiguos.
- **Evento (`pase_created`):** Registro de la creación de nuevos pases programados en el sistema de logs de Moodle.

## Requisitos y versiones probadas

- **Versión probada:** Moodle 5.3.1+ (Build: 20261124) sobre PHP 8.4 y PostgreSQL.
- **Compatibilidad:** Moodle 5.1 o superior (estructura con directorio público en `public/`).

## Instalación completa

1. Clona este repositorio dentro de la carpeta de plugins locales de Moodle:
   ```bash
   git clone [https://github.com/JRRdeveloper/moodle-local_cartelera.git](https://github.com/JRRdeveloper/moodle-local_cartelera.git) /ruta/a/moodle/public/local/cartelera
2. Ejecuta la actualización de base de datos y purga las cachés desde la terminal:
    ```bash
    php /ruta/a/moodle/public/admin/cli/upgrade.php --non-interactive
    php /ruta/a/moodle/admin/cli/purge_caches.php
