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
 * Create a scheduled pass for the course billboard.
 *
 * @package    local_cartelera
 * @copyright  2026 Jose Ramon Ramiro
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

require_once(__DIR__ . '/../../config.php');

$courseid = required_param('id', PARAM_INT);
$course = get_course($courseid);

require_login($course);
$context = context_course::instance($course->id);
require_capability('local/cartelera:manage', $context);

$returnurl = new moodle_url('/local/cartelera/index.php', ['id' => $course->id]);

$PAGE->set_url(new moodle_url('/local/cartelera/pase.php', ['id' => $course->id]));
$PAGE->set_context($context);
$PAGE->set_pagelayout('incourse');
$PAGE->set_title(get_string('addpase', 'local_cartelera'));
$PAGE->set_heading(format_string($course->fullname));

$mform = new \local_cartelera\form\pase_form();
$mform->set_data(['id' => $course->id]);

if ($mform->is_cancelled()) {
    redirect($returnurl);
} else if ($data = $mform->get_data()) {
    $record = new stdClass();
    $record->courseid = $course->id;
    $record->timecreated = time();
    $record->hora = (int) $data->hora;
    $record->titulo = trim($data->titulo);

    $record->id = $DB->insert_record('local_cartelera_pase', $record);

    $event = \local_cartelera\event\pase_created::create([
        'context' => $context,
        'objectid' => $record->id,
        'other' => [
            'titulo' => $record->titulo,
            'hora' => $record->hora,
        ],
    ]);
    $event->trigger();

    redirect(
        $returnurl,
        get_string('paseadded', 'local_cartelera'),
        null,
        \core\output\notification::NOTIFY_SUCCESS
    );
}

echo $OUTPUT->header();
echo $OUTPUT->heading(get_string('addpase', 'local_cartelera'));
$mform->display();
echo $OUTPUT->footer();