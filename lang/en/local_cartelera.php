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
 * English language strings for local_cartelera.
 *
 * @package    local_cartelera
 * @copyright  2026 Jose Ramon Ramiro
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['pluginname'] = 'Course Billboard';
$string['privacy:metadata'] = 'The Course Billboard plugin does not store any personal data.';
$string['cartelera:view'] = 'View course billboard';
$string['billboardtitle'] = 'Course billboard: {$a}';
$string['duedate'] = 'Due date';
$string['noduedate'] = 'No due date';
$string['notasks'] = 'There are no visible assignments in this course.';
$string['taskname'] = 'Assignment';
$string['viewcount'] = 'Number of times this billboard has been opened: {$a}';
$string['cartelera:manage'] = 'Manage scheduled billboard passes';
$string['addpase'] = 'Add pass';
$string['pasetitle'] = 'Title';
$string['pasehour'] = 'Hour (0-23)';
$string['errortitlelength'] = 'The title cannot exceed 100 characters.';
$string['errorduplicatepase'] = 'A scheduled pass with the same title and hour already exists in this course.';
$string['paseadded'] = 'Scheduled pass added successfully.';
$string['scheduledpasses'] = 'Scheduled passes';
$string['noscheduledpasses'] = 'There are no scheduled passes in this course yet.';
$string['eventpasecreated'] = 'Scheduled billboard pass created';
$string['taskcleanupvisits'] = 'Clean up old billboard visit passes';