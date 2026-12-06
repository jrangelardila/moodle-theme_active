<?php
// This file is part of Moodle - https://moodle.org/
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
// along with Moodle.  If not, see <https://www.gnu.org/licenses/>.

/**
 * Course progress settings tab.
 *
 * @package     theme_active
 * @copyright   2026 Jhon Rangel <jrangelardila@gmail.com>
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$page = new admin_settingpage('theme_active_courseprogress', get_string('courseprogresssettings', 'theme_active'));

$page->add(new admin_setting_heading(
    'theme_active/courseprogresssettings_heading',
    get_string('courseprogresssettings', 'theme_active'),
    get_string('courseprogresssettings_desc', 'theme_active')
));

// Hide the activities that the student cannot see on the course page (enabled by default).
$setting = new admin_setting_configcheckbox(
    'theme_active/progresshidehidden',
    get_string('progresshidehidden', 'theme_active'),
    get_string('progresshidehidden_desc', 'theme_active'),
    1
);
// The cached progress (course cards and header bar) does not depend on the setting in its key.
$setting->set_updatedcallback('theme_active_purge_course_progress_cache');
$page->add($setting);

$settings->add($page);
