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
use PHPUnit\Framework\Attributes\CoversClass;

/**
 * Tests for the local_cartelera_get_pases external function.
 *
 * @package    local_cartelera
 * @copyright  2026 Jose Ramon Ramiro
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
#[CoversClass(get_pases::class)]
final class get_pases_test extends \advanced_testcase {

    /**
     * Returns scheduled passes ordered by hour and excludes visits and other courses.
     */
    public function test_execute_returns_ordered_pases_and_excludes_visits(): void {
        global $DB;

        $this->resetAfterTest(true);

        $course = $this->getDataGenerator()->create_course();
        $othercourse = $this->getDataGenerator()->create_course();
        $student = $this->getDataGenerator()->create_user();
        $this->getDataGenerator()->enrol_user($student->id, $course->id, 'student');

        $now = time();
        $DB->insert_record('local_cartelera_pase', (object) [
            'courseid'    => $course->id,
            'timecreated' => $now,
            'hora'        => 18,
            'titulo'      => 'Sesión de tarde',
        ]);
        $DB->insert_record('local_cartelera_pase', (object) [
            'courseid'    => $course->id,
            'timecreated' => $now,
            'hora'        => 10,
            'titulo'      => 'Matinal',
        ]);
        $DB->insert_record('local_cartelera_pase', (object) [
            'courseid'    => $course->id,
            'timecreated' => $now,
            'hora'        => 0,
            'titulo'      => null,
        ]);
        $DB->insert_record('local_cartelera_pase', (object) [
            'courseid'    => $othercourse->id,
            'timecreated' => $now,
            'hora'        => 12,
            'titulo'      => 'Pase de otro curso',
        ]);

        $this->setUser($student);

        $result = get_pases::execute($course->id);
        $result = external_api::clean_returnvalue(get_pases::execute_returns(), $result);

        $this->assertCount(2, $result);
        $this->assertSame(10, $result[0]['hora']);
        $this->assertSame('Matinal', $result[0]['titulo']);
        $this->assertSame(18, $result[1]['hora']);
        $this->assertSame('Sesión de tarde', $result[1]['titulo']);
    }

    /**
     * A user not enrolled in the course cannot call get_pases.
     */
    public function test_execute_not_enrolled_throws_exception(): void {
        $this->resetAfterTest(true);

        $course = $this->getDataGenerator()->create_course();
        $outsider = $this->getDataGenerator()->create_user();

        $this->setUser($outsider);

        $this->expectException(\require_login_exception::class);
        get_pases::execute($course->id);
    }

    /**
     * An enrolled user without local/cartelera:view cannot call get_pases.
     */
    public function test_execute_without_capability_throws_exception(): void {
        global $DB;

        $this->resetAfterTest(true);

        $course = $this->getDataGenerator()->create_course();
        $student = $this->getDataGenerator()->create_user();
        $this->getDataGenerator()->enrol_user($student->id, $course->id, 'student');

        $context = \core\context\course::instance($course->id);
        $studentrole = $DB->get_record('role', ['shortname' => 'student'], '*', MUST_EXIST);
        assign_capability('local/cartelera:view', CAP_PROHIBIT, $studentrole->id, $context->id, true);
        accesslib_clear_all_caches_for_unit_testing();

        $this->setUser($student);

        $this->expectException(\required_capability_exception::class);
        get_pases::execute($course->id);
    }
}