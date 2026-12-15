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

namespace local_cartelera\external;

use core_external\external_api;
use core_external\external_function_parameters;
use core_external\external_multiple_structure;
use core_external\external_single_structure;
use core_external\external_value;
use core_external\util;

defined('MOODLE_INTERNAL') || die();

/**
 * Returns the scheduled slots of the billboard of a course.
 *
 * @package    local_cartelera
 * @copyright  2026 Jose Ramon Ramiro
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class get_pases extends external_api {

    /**
     * Describe the parameters.
     *
     * @return external_function_parameters
     */
    public static function execute_parameters(): external_function_parameters {
        return new external_function_parameters([
            'courseid' => new external_value(PARAM_INT, 'Course id'),
        ]);
    }

    /**
     * Get the scheduled slots (the ones with a title) of a course.
     *
     * @param int $courseid course id
     * @return array list of slots
     */
    public static function execute(int $courseid): array {
        global $DB;

        // 1. Validar y limpiar los parámetros recibidos.
        $params = self::validate_parameters(self::execute_parameters(), ['courseid' => $courseid]);

        // 2. Validar contexto (comprueba acceso/matrícula al curso) y exigir capacidad.
        $context = \core\context\course::instance($params['courseid']);
        self::validate_context($context);
        require_capability('local/cartelera:view', $context);

        // 3. Consultar solo los pases programados (titulo IS NOT NULL) y solo las columnas necesarias.
        $pases = $DB->get_records_select(
            'local_cartelera_pase',
            'courseid = :courseid AND titulo IS NOT NULL',
            ['courseid' => $params['courseid']],
            'hora ASC, id ASC',
            'id, hora, titulo'
        );

        // 4. Construir la lista indexada con los tipos exactos declarados en execute_returns().
        $result = [];
        foreach ($pases as $pase) {
            $result[] = [
                'id'     => (int) $pase->id,
                'hora'   => (int) $pase->hora,
                'titulo' => util::format_string($pase->titulo, $context),
            ];
        }

        return $result;
    }

    /**
     * Describe the return value.
     *
     * @return external_multiple_structure
     */
    public static function execute_returns(): external_multiple_structure {
        return new external_multiple_structure(
            new external_single_structure([
                'id'     => new external_value(PARAM_INT, 'Slot id'),
                'hora'   => new external_value(PARAM_INT, 'Hour of the day, 0 to 23'),
                'titulo' => new external_value(PARAM_TEXT, 'Slot title'),
            ])
        );
    }
}