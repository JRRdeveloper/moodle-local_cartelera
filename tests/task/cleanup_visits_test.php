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

use PHPUnit\Framework\Attributes\CoversClass;

/**
 * Tests for the cleanup_visits scheduled task.
 *
 * @package    local_cartelera
 * @copyright  2026 Jose Ramon Ramiro
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
#[CoversClass(cleanup_visits::class)]
final class cleanup_visits_test extends \advanced_testcase {

    /**
     * Deletes visits older than 30 days and keeps recent visits and scheduled passes.
     */
    public function test_execute_deletes_only_old_visits(): void {
        global $DB;

        $this->resetAfterTest(true);

        $course = $this->getDataGenerator()->create_course();
        $now = time();

        $oldvisitid = $DB->insert_record('local_cartelera_pase', (object) [
            'courseid'    => $course->id,
            'timecreated' => $now - (35 * DAYSECS),
            'hora'        => 0,
            'titulo'      => null,
        ]);
        $recentvisitid = $DB->insert_record('local_cartelera_pase', (object) [
            'courseid'    => $course->id,
            'timecreated' => $now - (5 * DAYSECS),
            'hora'        => 0,
            'titulo'      => null,
        ]);
        $oldpassid = $DB->insert_record('local_cartelera_pase', (object) [
            'courseid'    => $course->id,
            'timecreated' => $now - (60 * DAYSECS),
            'hora'        => 20,
            'titulo'      => 'Clásico de archivo',
        ]);

        $task = new cleanup_visits();
        // Ajusta esta expresión regular al texto exacto de tu mtrace() en cleanup_visits.php.
        $this->expectOutputRegex('/eliminados 1 pases de visita/');
        $task->execute();

        $this->assertFalse($DB->record_exists('local_cartelera_pase', ['id' => $oldvisitid]));
        $this->assertTrue($DB->record_exists('local_cartelera_pase', ['id' => $recentvisitid]));
        $this->assertTrue($DB->record_exists('local_cartelera_pase', ['id' => $oldpassid]));
    }
}
