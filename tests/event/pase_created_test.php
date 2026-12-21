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

namespace local_cartelera\event;

use PHPUnit\Framework\Attributes\CoversClass;

/**
 * Tests for the pase_created event.
 *
 * @package    local_cartelera
 * @copyright  2026 Jose Ramon Ramiro
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
#[CoversClass(pase_created::class)]
final class pase_created_test extends \advanced_testcase {

    /**
     * Triggering pase_created emits the event with expected context, objectid and payload.
     */
    public function test_event_trigger_and_properties(): void {
        global $DB;

        $this->resetAfterTest(true);

        $course = $this->getDataGenerator()->create_course();
        $teacher = $this->getDataGenerator()->create_user();
        $this->setUser($teacher);

        $paseid = $DB->insert_record('local_cartelera_pase', (object) [
            'courseid'    => $course->id,
            'timecreated' => time(),
            'hora'        => 21,
            'titulo'      => 'Estreno',
        ]);

        $context = \core\context\course::instance($course->id);
        $sink = $this->redirectEvents();

        $event = pase_created::create([
            'context'  => $context,
            'objectid' => $paseid,
            'other'    => [
                'titulo' => 'Estreno',
                'hora'   => 21,
            ],
        ]);
        $event->trigger();

        $events = $sink->get_events();
        $sink->close();

        $this->assertCount(1, $events);
        $emitted = reset($events);
        $this->assertInstanceOf(pase_created::class, $emitted);
        $this->assertEquals($context->id, $emitted->contextid);
        $this->assertEquals($paseid, $emitted->objectid);
        $this->assertEquals($course->id, $emitted->courseid);
        $this->assertEquals($teacher->id, $emitted->userid);
        $this->assertSame('Estreno', $emitted->other['titulo']);
        $this->assertSame(21, $emitted->other['hora']);
        $this->assertStringContainsString('Estreno', $emitted->get_description());
        $this->assertStringContainsString('/local/cartelera/index.php?id=' . $course->id, $emitted->get_url()->out(false));
    }
}
