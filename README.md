# Cartelera del curso (`local_cartelera`)

Plugin local para Moodle que proporciona una cartelera por curso (`local/cartelera/index.php?id=IDCURSO`) donde los estudiantes y docentes pueden consultar las tareas (`mod_assign`) visibles para su perfil y los pases programados del curso, registrando además cada acceso ("pase de visita"), limpiando automáticamente las visitas antiguas y exponiendo los pases mediante un servicio web REST.

## Novedades en la versión 0.4.0

- **Servicio web externo (`local_cartelera_get_pases`):** Declarado en `db/services.php` e implementado en `classes/external/get_pases.php` (`\core_external\external_api`). Devuelve en JSON/XML los pases programados (`id`, `hora`, `titulo`) de un curso ordenados por hora, validando parámetros (`validate_parameters()`), contexto de matrícula (`validate_context()`) y la capacidad `local/cartelera:view`.
- **Plantillas Mustache (`templates/`):** Separación entre lógica y presentación mediante `templates/cartelera.mustache` y el partial reutilizable `templates/pases_lista.mustache`, con documentación `@template`, cadenas internacionalizadas (`{{#str}}`) y prevención de XSS.
- **Output API (`\local_cartelera\output\cartelera`):** Clase `renderable` y `templatable` en `classes/output/cartelera.php` que prepara los datos escalares y sanea los títulos con `format_string()` antes de renderizar la vista en `index.php` con `$OUTPUT->render()`.

## Requisitos y versiones probadas

- **Versión probada:** Moodle 5.3.1+ (Build: 20261124) sobre PHP 8.x y PostgreSQL.
- **Compatibilidad:** Moodle 5.1 o superior (estructura con directorio público en `public/`).

## Instalación completa

1. Clona este repositorio dentro de la carpeta de plugins locales de Moodle:
   ```bash
   git clone [https://github.com/JRRdeveloper/moodle-local_cartelera.git](https://github.com/JRRdeveloper/moodle-local_cartelera.git) /ruta/a/moodle/public/local/cartelera
