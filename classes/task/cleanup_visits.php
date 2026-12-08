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

namespace local_cartelera\task;

defined('MOODLE_INTERNAL') || die();

/**
 * Scheduled task to remove billboard visit passes older than 30 days.
 *
 * @package    local_cartelera
 * @copyright  2026 Jose Ramon Ramiro
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class cleanup_visits extends \core\task\scheduled_task {

    /**
     * Get a descriptive name for this task (shown to admins).
     *
     * @return string
     */
    public function get_name() {
        return get_string('taskcleanupvisits', 'local_cartelera');
    }

    /**
     * Execute the scheduled task: delete visit passes (titulo IS NULL) older than 30 days.
     */
    public function execute() {
        global $DB;

        $cutoff = time() - (30 * DAYSECS);
        $select = 'titulo IS NULL AND timecreated < :cutoff';
        $params = ['cutoff' => $cutoff];

        $deleted = $DB->count_records_select('local_cartelera_pase', $select, $params);
        $DB->delete_records_select('local_cartelera_pase', $select, $params);

        mtrace("local_cartelera: eliminados {$deleted} pases de visita con mas de 30 dias.");
    }
}