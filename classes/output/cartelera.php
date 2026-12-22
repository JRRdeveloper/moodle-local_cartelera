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

namespace local_cartelera\output;

use renderable;
use renderer_base;
use templatable;

/**
 * The billboard of a course, ready to be rendered with the cartelera template.
 *
 * @package    local_cartelera
 * @copyright  2026 Jose Ramon Ramiro
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class cartelera implements renderable, templatable {
    /**
     * Constructor.
     *
     * @param int $courseid course id
     * @param int $viewcount number of visits
     * @param array $pases scheduled slot records
     * @param \context $context context used to format the titles
     * @param bool $canmanage whether the user can add slots
     */
    public function __construct(
        /** @var int Course ID. */
        private int $courseid,
        /** @var int Number of times the billboard has been opened. */
        private int $viewcount,
        /** @var array List of scheduled passes. */
        private array $pases,
        /** @var \context Course context. */
        private \context $context,
        /** @var bool Whether the current user can manage passes. */
        private bool $canmanage,
    ) {
    }

    /**
     * Export the data for the template: only arrays and scalars.
     *
     * @param renderer_base $output
     * @return array
     */
    public function export_for_template(renderer_base $output): array {
        $pases = [];
        foreach ($this->pases as $pase) {
            $pases[] = [
                'id'        => (int) $pase->id,
                'horatexto' => sprintf('%02d:00', (int) $pase->hora),
                // Ya pasa por format_string(): por eso la plantilla puede usar {{{titulo}}}.
                'titulo'    => format_string($pase->titulo, true, ['context' => $this->context]),
            ];
        }

        return [
            'viewcount' => $this->viewcount,
            'haypases'  => !empty($pases),
            'pases'     => $pases,
            'canmanage' => $this->canmanage,
            'addurl'    => (new \moodle_url('/local/cartelera/pase.php', ['id' => $this->courseid]))->out(false),
        ];
    }
}
