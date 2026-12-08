<?php
// This file is part of Moodle - http://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.
//
// Moodle is distributed in the hope that it will be useful,
// but WITHOUT ANY WARRANTY; without even the implied warranty of
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
// GNU General Public License for more details.
//
// You should have received a copy of the GNU General Public License
// along with Moodle.  If not, see <http://www.gnu.org/licenses/>.

/**
 * Course billboard main page.
 *
 * @package    local_cartelera
 * @copyright  2026 Jose Ramon Ramiro
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

require_once(__DIR__ . '/../../config.php');

// 1. Parámetros limpios.
$courseid = required_param('id', PARAM_INT);

// 2. Cargar el registro del curso y exigir login + matrícula en el curso.
$course = get_course($courseid);
require_login($course);

// 3. Comprobar la capacidad propia en el contexto de este curso.
$context = context_course::instance($course->id);
require_capability('local/cartelera:view', $context);

// 4. Configurar $PAGE antes de cualquier salida.
$PAGE->set_url(new moodle_url('/local/cartelera/index.php', ['id' => $course->id]));
$PAGE->set_context($context);
$PAGE->set_pagelayout('incourse');
$PAGE->set_title(get_string('billboardtitle', 'local_cartelera', format_string($course->shortname)));
$PAGE->set_heading(format_string($course->fullname));

// 5. Registrar un nuevo pase de visita (titulo = NULL) y contar SOLO los pases de visita.
$now = time();
$visit = new stdClass();
$visit->courseid = $course->id;
$visit->timecreated = $now;
$visit->hora = (int) userdate($now, '%H');
$visit->titulo = null;
$DB->insert_record('local_cartelera_pase', $visit);

$viewcount = $DB->count_records_select(
    'local_cartelera_pase',
    'courseid = :courseid AND titulo IS NULL',
    ['courseid' => $course->id]
);

// 6. Obtener los pases programados (titulo IS NOT NULL) del curso ordenados por hora.
$scheduledpasses = $DB->get_records_select(
    'local_cartelera_pase',
    'courseid = :courseid AND titulo IS NOT NULL',
    ['courseid' => $course->id],
    'hora ASC, id ASC'
);

// 7. Obtener tareas ('assign') visibles para el usuario actual sin hacer spoilers.
$modinfo = get_fast_modinfo($course);
$assigncms = $modinfo->get_instances_of('assign');

$visibletasks = [];
if (!empty($assigncms)) {
    $assignrecords = $DB->get_records('assign', ['course' => $course->id], '', 'id, duedate');

    foreach ($assigncms as $cm) {
        if (!$cm->uservisible) {
            continue;
        }

        $duedate = $assignrecords[$cm->instance]->duedate ?? 0;
        $duedatestr = $duedate > 0
            ? userdate($duedate)
            : get_string('noduedate', 'local_cartelera');

        $visibletasks[] = [
            'name'    => $cm->get_formatted_name(),
            'url'     => $cm->url,
            'duedate' => $duedatestr,
        ];
    }
}

// 8. Renderizado con $OUTPUT.
echo $OUTPUT->header();
echo $OUTPUT->heading(get_string('pluginname', 'local_cartelera'));

echo html_writer::tag(
    'p',
    get_string('viewcount', 'local_cartelera', $viewcount),
    ['class' => 'alert alert-info']
);

if (has_capability('local/cartelera:manage', $context)) {
    $addurl = new moodle_url('/local/cartelera/pase.php', ['id' => $course->id]);
    echo html_writer::div(
        $OUTPUT->single_button($addurl, get_string('addpase', 'local_cartelera'), 'get'),
        'mb-3'
    );
}

// Bloque A: Tabla de pases programados (con salida escapada mediante s()).
echo $OUTPUT->heading(get_string('scheduledpasses', 'local_cartelera'), 3);

if (empty($scheduledpasses)) {
    echo $OUTPUT->notification(
        get_string('noscheduledpasses', 'local_cartelera'),
        \core\output\notification::NOTIFY_INFO
    );
} else {
    $pasestable = new html_table();
    $pasestable->head = [
        get_string('pasetitle', 'local_cartelera'),
        get_string('pasehour', 'local_cartelera'),
    ];

    foreach ($scheduledpasses as $sp) {
        $pasestable->data[] = [
            s($sp->titulo),
            sprintf('%02d:00', (int) $sp->hora),
        ];
    }

    echo html_writer::table($pasestable);
}

// Bloque B: Tabla de tareas visibles del curso.
echo $OUTPUT->heading(get_string('taskname', 'local_cartelera'), 3);

if (empty($visibletasks)) {
    echo $OUTPUT->notification(
        get_string('notasks', 'local_cartelera'),
        \core\output\notification::NOTIFY_INFO
    );
} else {
    $table = new html_table();
    $table->head = [
        get_string('taskname', 'local_cartelera'),
        get_string('duedate', 'local_cartelera'),
    ];

    foreach ($visibletasks as $task) {
        $tasklink = html_writer::link($task['url'], $task['name']);
        $table->data[] = [$tasklink, $task['duedate']];
    }

    echo html_writer::table($table);
}

echo $OUTPUT->footer();