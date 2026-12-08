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
 * Upgrade steps for local_cartelera.
 *
 * @package    local_cartelera
 * @copyright  2026 Jose Ramon Ramiro
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

/**
 * Execute local_cartelera upgrade from the given old version.
 *
 * @param int $oldversion la versión que había instalada
 * @return bool
 */
function xmldb_local_cartelera_upgrade($oldversion) {
    global $DB;
    $dbman = $DB->get_manager();

    if ($oldversion < 2026120100) {
        // Define field hora to be added to local_cartelera_pase.
        $table = new xmldb_table('local_cartelera_pase');
        $field = new xmldb_field('hora', XMLDB_TYPE_INTEGER, '2', null, XMLDB_NOTNULL, null, '0', 'timecreated');

        // Conditionally launch add field hora.
        if (!$dbman->field_exists($table, $field)) {
            $dbman->add_field($table, $field);
        }

        // Cartelera savepoint reached.
        upgrade_plugin_savepoint(true, 2026120100, 'local', 'cartelera');
    }
    if ($oldversion < 2026120700) {
        // Definir el campo titulo (varchar 100, admite NULL, después de hora).
        $table = new xmldb_table('local_cartelera_pase');
        $field = new xmldb_field('titulo', XMLDB_TYPE_CHAR, '100', null, null, null, null, 'hora');

        // Añadir el campo de forma condicional.
        if (!$dbman->field_exists($table, $field)) {
            $dbman->add_field($table, $field);
        }

        // Guardar punto de control de la actualización.
        upgrade_plugin_savepoint(true, 2026120700, 'local', 'cartelera');
    }
    
    return true;
}