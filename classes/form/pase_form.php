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

namespace local_cartelera\form;

defined('MOODLE_INTERNAL') || die();

require_once($CFG->libdir . '/formslib.php');

/**
 * Form for creating a scheduled pass in the course billboard.
 *
 * @package    local_cartelera
 * @copyright  2026 Jose Ramon Ramiro
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class pase_form extends \moodleform {

    /**
     * Defines the form elements and basic validation rules.
     */
    public function definition() {
        $mform = $this->_form;

        // Campo oculto para conservar el ID del curso al hacer POST.
        $mform->addElement('hidden', 'id');
        $mform->setType('id', PARAM_INT);

        // Campo Título (obligatorio, máximo 100 caracteres).
        $mform->addElement('text', 'titulo', get_string('pasetitle', 'local_cartelera'), ['size' => 50, 'maxlength' => 100]);
        $mform->setType('titulo', PARAM_TEXT);
        $mform->addRule('titulo', get_string('required'), 'required', null, 'client');
        $mform->addRule('titulo', get_string('errortitlelength', 'local_cartelera'), 'maxlength', 100, 'server');

        // Campo Hora (desplegable de 0 a 23).
        $hours = [];
        for ($h = 0; $h <= 23; $h++) {
            $hours[$h] = sprintf('%02d:00', $h);
        }
        $mform->addElement('select', 'hora', get_string('pasehour', 'local_cartelera'), $hours);
        $mform->setType('hora', PARAM_INT);
        $mform->addRule('hora', get_string('required'), 'required', null, 'client');

        // Botones estándar Guardar cambios / Cancelar.
        $this->add_action_buttons(true, get_string('savechanges'));
    }

    /**
     * Server-side validation to reject duplicate scheduled passes (same title and hour in the course).
     *
     * @param array $data array of ("fieldname"=>value) of submitted data
     * @param array $files array of uploaded files "element_name"=>tmp_file_path
     * @return array of "element_name"=>"error_description" if there are errors
     */
    public function validation($data, $files) {
        global $DB;

        $errors = parent::validation($data, $files);

        $titulo = trim($data['titulo'] ?? '');
        $hora = (int) ($data['hora'] ?? 0);
        $courseid = (int) ($data['id'] ?? 0);

        if ($titulo === '') {
            $errors['titulo'] = get_string('required');
            return $errors;
        }

        if (\core_text::strlen($titulo) > 100) {
            $errors['titulo'] = get_string('errortitlelength', 'local_cartelera');
            return $errors;
        }

        // Comprobar si ya existe en este curso un pase programado con el mismo título y hora.
        $sql = "courseid = :courseid AND hora = :hora AND " . $DB->sql_compare_text('titulo') . " = " . $DB->sql_compare_text(':titulo');
        $params = [
            'courseid' => $courseid,
            'hora' => $hora,
            'titulo' => $titulo,
        ];

        if ($DB->record_exists_select('local_cartelera_pase', $sql, $params)) {
            $errors['titulo'] = get_string('errorduplicatepase', 'local_cartelera');
        }

        return $errors;
    }
}