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

namespace theme_active;

use availability_date\condition as date_condition;
use availability_group\condition as group_condition;
use core_availability\tree;

defined('MOODLE_INTERNAL') || die();

global $CFG;
require_once($CFG->dirroot . '/theme/active/lib.php');
require_once($CFG->libdir . '/completionlib.php');

/**
 * Tests of the activities listed by the course progress (page, header bar and course cards).
 *
 * @package     theme_active
 * @category    test
 * @copyright   2026 Jhon Rangel <jrangelardila@gmail.com>
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @covers      ::theme_active_get_progress_activities
 * @covers      ::theme_active_get_user_course_progress
 * @covers      ::theme_active_progress_hides_hidden
 */
final class courseprogress_test extends \advanced_testcase {
    /** @var \stdClass Course with completion. */
    private \stdClass $course;

    /** @var \stdClass Student. */
    private \stdClass $student;

    /** @var array Course module ids keyed by case name. */
    private array $cmids = [];

    /**
     * A course with one activity of each visibility case, all with manual completion.
     */
    protected function setUp(): void {
        global $CFG;
        parent::setUp();
        $this->resetAfterTest();
        $CFG->enablecompletion = 1;
        $CFG->enableavailability = 1;
        $CFG->allowstealth = 1;

        $generator = $this->getDataGenerator();
        $this->course = $generator->create_course(['enablecompletion' => 1]);
        $this->student = $generator->create_and_enrol($this->course, 'student');
        $othergroup = $generator->create_group(['courseid' => $this->course->id]);

        $future = time() + WEEKSECS;
        $cases = [
            'normal' => [],
            'hidden' => ['visible' => 0],
            'greyed' => ['availability' => json_encode(tree::get_root_json(
                [date_condition::get_json(date_condition::DIRECTION_FROM, $future)],
                tree::OP_AND,
                true
            ))],
            'hiddenbyrestriction' => ['availability' => json_encode(tree::get_root_json(
                [date_condition::get_json(date_condition::DIRECTION_FROM, $future)],
                tree::OP_AND,
                false
            ))],
            'stealth' => ['visibleoncoursepage' => 0],
            'othergroup' => ['availability' => json_encode(tree::get_root_json(
                [group_condition::get_json($othergroup->id)],
                tree::OP_AND,
                false
            ))],
        ];
        foreach ($cases as $name => $options) {
            $page = $generator->create_module('page', ['course' => $this->course->id, 'name' => $name,
                'completion' => COMPLETION_TRACKING_MANUAL] + $options);
            $this->cmids[$name] = (int) $page->cmid;
        }
        \cache::make('theme_active', 'courseprogress')->purge();
    }

    /**
     * Names of the activities listed for the student.
     *
     * @return string[]
     */
    private function listed(): array {
        $names = array_flip($this->cmids);
        $listed = [];
        foreach (array_keys(theme_active_get_progress_activities($this->course, (int) $this->student->id)) as $cmid) {
            $listed[] = $names[$cmid];
        }
        sort($listed);
        return $listed;
    }

    /**
     * The setting is enabled when it has not been saved yet (its default).
     */
    public function test_setting_default_is_enabled(): void {
        unset_config('progresshidehidden', 'theme_active');
        $this->assertTrue(theme_active_progress_hides_hidden());
        set_config('progresshidehidden', 0, 'theme_active');
        $this->assertFalse(theme_active_progress_hides_hidden());
        set_config('progresshidehidden', 1, 'theme_active');
        $this->assertTrue(theme_active_progress_hides_hidden());
    }

    /**
     * Enabled (default): only what the student can see on the course page, as core.
     */
    public function test_enabled_lists_what_the_student_can_see(): void {
        unset_config('progresshidehidden', 'theme_active');
        $this->assertSame(['greyed', 'normal'], $this->listed());
    }

    /**
     * Disabled: every activity with completion except the hidden ones.
     */
    public function test_disabled_lists_restricted_activities(): void {
        set_config('progresshidehidden', 0, 'theme_active');
        $this->assertSame(['greyed', 'hiddenbyrestriction', 'normal', 'othergroup', 'stealth'], $this->listed());
    }

    /**
     * The percentage counts the listed activities only, and matches core when the setting is enabled.
     */
    public function test_percentage(): void {
        $completion = new \completion_info($this->course);
        $modinfo = get_fast_modinfo($this->course);
        $completion->update_state($modinfo->get_cm($this->cmids['normal']), COMPLETION_COMPLETE, $this->student->id);

        unset_config('progresshidehidden', 'theme_active');
        $progress = theme_active_get_user_course_progress($this->course, (int) $this->student->id);
        $this->assertSame(['percent' => 50, 'completed' => 1, 'total' => 2], $progress);
        $core = \core_completion\progress::get_course_progress_percentage($this->course, $this->student->id);
        $this->assertSame((int) floor($core), $progress['percent']);

        // The cached value is purged by the setting callback.
        set_config('progresshidehidden', 0, 'theme_active');
        theme_active_purge_course_progress_cache('theme_active/progresshidehidden');
        $progress = theme_active_get_user_course_progress($this->course, (int) $this->student->id);
        $this->assertSame(['percent' => 20, 'completed' => 1, 'total' => 5], $progress);
    }

    /**
     * Enabled: a completed course is 100%, as core, even when no activity is counted.
     */
    public function test_completed_course_without_counted_activities(): void {
        global $DB;
        // Only keep activities that are not counted when the setting is enabled.
        foreach (['normal', 'greyed'] as $name) {
            course_delete_module($this->cmids[$name]);
        }
        $this->course = $DB->get_record('course', ['id' => $this->course->id]);
        (new \completion_completion(['userid' => $this->student->id, 'course' => $this->course->id]))->mark_complete();

        unset_config('progresshidehidden', 'theme_active');
        $this->assertSame([], $this->listed());
        $progress = theme_active_get_user_course_progress($this->course, (int) $this->student->id);
        $this->assertSame(['percent' => 100, 'completed' => 0, 'total' => 0], $progress);
        $core = \core_completion\progress::get_course_progress_percentage($this->course, $this->student->id);
        $this->assertEquals(100, $core);
    }
}
