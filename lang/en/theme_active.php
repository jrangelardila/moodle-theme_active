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
 * Plugin strings are defined here.
 *
 * @package     theme_active
 * @category    string
 * @copyright   2024 Jhon Rangel <jrangelardila@gmail.com>
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['accentcolor'] = 'Accent color';
$string['accentcolor_desc'] = 'Optional third brand color. It is used as the last color of the strip under the top navigation bar and in the footer details (icons, separators, hover). If empty, the strip uses a lighter primary color and the footer a lighter secondary color.';
$string['active:changesettings'] = 'Change theme settings';
$string['activitylist'] = 'Activity checklist';
$string['advancedsettings'] = 'Advanced';
$string['backtocourse'] = 'Back to course';
$string['brandingsettings'] = 'Branding';
$string['cachedef_courseimage'] = 'Course image of each course';
$string['cachedef_courseprogress'] = 'User progress in each course (cards and progress bar)';
$string['cachedef_courseteachers'] = 'Active teachers of each course (course header and cards)';
$string['cardprogress'] = 'Course progress';
$string['cardprogress_complete'] = 'Completed';
$string['completionpending'] = 'Pending completion';
$string['configtitle'] = 'Theme Active';
$string['contentwidth'] = 'Content width';
$string['contentwidth_desc'] = 'Maximum width of the main content area (60% to 100%).';
$string['coursecalendar'] = 'Course calendar';
$string['courseheaderimage'] = 'Course header image';
$string['courseheaderimage_desc'] = 'Shown as the header banner of courses that have no course image of their own. If empty, the institution banner bundled with the theme is used.';
$string['coursehidden'] = 'Hidden';
$string['courseprogress'] = 'Course progress';
$string['courseprogresssettings'] = 'Course progress';
$string['courseprogresssettings_desc'] = 'Course progress page, progress bar of the course header and progress of the course cards.';
$string['downloadapp'] = 'Download the app';
$string['exportprint'] = 'Export / Print';
$string['facebook_url'] = 'Facebook';
$string['facebook_url_desc'] = 'Full URL to your Facebook page (e.g. https://facebook.com/yourpage).';
$string['favicon'] = 'Favicon';
$string['favicon_desc'] = 'Upload a favicon (.ico or .png) shown in the browser tab.';
$string['follow_social_media'] = 'Follow us';
$string['footercolor'] = 'Footer background color';
$string['footercolor_desc'] = 'Background of the page footer. Use a dark color: the footer text is white. If empty, it is the secondary color darkened (with a very dark secondary color the footer can turn black).';
$string['footersettings'] = 'Footer';
$string['footersettings_desc'] = 'Configure the links and social media icons displayed in the site footer.';
$string['forumnav_aria'] = 'Discussion navigation';
$string['forumnav_next'] = 'Next discussion';
$string['forumnav_prev'] = 'Previous discussion';
$string['generalsettings'] = 'General';
$string['generatedon'] = 'Generated on';
$string['headersymbol'] = 'Header symbol';
$string['headersymbol_desc'] = 'Institution symbol shown in the box next to the page title. Use a square image (PNG, SVG or WebP, at least 72 × 72 px), preferably white with a transparent background, because the box has the primary color behind it. If empty, the symbol bundled with the theme is used.';
$string['headerteacher'] = 'Instructor: {$a}';
$string['headerteachers'] = '{$a} instructors';
$string['information'] = 'Information';
$string['instagram_url'] = 'Instagram';
$string['instagram_url_desc'] = 'Full URL to your Instagram profile.';
$string['instructor'] = 'Instructor';
$string['linkedin_url'] = 'LinkedIn';
$string['linkedin_url_desc'] = 'Full URL to your LinkedIn page.';
$string['loginimage'] = 'Login image';
$string['loginimage_desc'] = 'Logo or image displayed above the login form.';
$string['loginlogo'] = 'Login logo';
$string['loginlogo_desc'] = 'Upload a logo shown on the login page. If empty, the main logo is used.';
$string['loginposition'] = 'Form position';
$string['loginposition_center'] = 'Center';
$string['loginposition_desc'] = 'Horizontal position of the login form on desktop. On mobile it is always centered.';
$string['loginposition_left'] = 'Left';
$string['loginposition_right'] = 'Right';
$string['loginsettings'] = 'Login';
$string['logo'] = 'Logo';
$string['logo_desc'] = 'Upload the site logo displayed in the navbar.';
$string['manualcompletion'] = 'Mark as done manually';
$string['moodleapp_android'] = 'Google Play';
$string['moodleapp_android_url'] = 'Moodle app — Android (Google Play)';
$string['moodleapp_android_url_desc'] = 'URL to the Moodle app on Google Play Store.';
$string['moodleapp_ios'] = 'App Store';
$string['moodleapp_ios_url'] = 'Moodle app — iOS (App Store)';
$string['moodleapp_ios_url_desc'] = 'URL to the Moodle app on the Apple App Store.';
$string['overdue'] = 'Overdue';
$string['pluginname'] = 'Theme Active';
$string['primarycolor'] = 'Primary color';
$string['primarycolor_desc'] = 'The main brand color used throughout the site (buttons, links, etc.).';
$string['privacy'] = 'Privacy policy';
$string['privacy:metadata'] = 'The Active theme does not store any personal data. It only reads the drawer preferences, which belong to the Boost theme, and the dark mode preference, which belongs to the local_boost_dark plugin.';
$string['progresshidehidden'] = 'Hide the activities that the student cannot see';
$string['progresshidehidden_desc'] = 'Applies to the course progress page, the course progress bar and the course cards. Enabled: it only counts the activities with completion that the student can open and those shown greyed out by an access restriction other than a group or grouping one. It leaves out the activities hidden by a restriction, those in restricted sections (unless greyed out by their own restriction), those not shown on the course page and those restricted to other groups. If the student has completed the course, the progress is 100%. Disabled: it counts every activity with completion except the hidden ones and those in hidden sections. Restricted activities are listed without a link, but the student sees their name, section, dates and completion conditions.';
$string['progressof'] = '{$a->completed} of {$a->total} activities completed';
$string['quicklink_icon'] = 'Icon';
$string['quicklink_icon_desc'] = 'FontAwesome class without the "fa-" prefix (e.g. "graduation-cap", "book", "globe"). Browse icons at <a href="https://fontawesome.com/v4/icons/" target="_blank">fontawesome.com/v4/icons</a>.';
$string['quicklink_label'] = 'Label';
$string['quicklink_label_desc'] = 'Text displayed on the button.';
$string['quicklink_number'] = 'Link {$a}';
$string['quicklink_target'] = 'Open in';
$string['quicklink_target_blank'] = 'New tab';
$string['quicklink_target_desc'] = 'Where the link should open.';
$string['quicklink_target_self'] = 'Same window';
$string['quicklink_url'] = 'URL';
$string['quicklink_url_desc'] = 'Full URL the button links to.';
$string['quicklinks'] = 'Quick links';
$string['quicklinks_desc'] = 'Configure shortcut buttons displayed on the dashboard. Leave label and URL empty to hide a slot.';
$string['rawscss'] = 'Raw SCSS';
$string['rawscss_desc'] = 'SCSS or CSS rules added at the end of the theme styles.';
$string['rawscsspre'] = 'Raw initial SCSS';
$string['rawscsspre_desc'] = 'SCSS code applied before compiling the theme, usually to set Bootstrap or theme variables.';
$string['restricted'] = 'Restricted';
$string['secondarycolor'] = 'Secondary color';
$string['secondarycolor_desc'] = 'The secondary color. Besides secondary buttons, it is the second color of the header and main button gradients, the base of the footer, the login button and the page background tint.';
$string['sendmessage'] = 'Send message';
$string['showallcourses'] = 'Show all courses ({$a} hidden)';
$string['showcardprogress'] = 'Show progress on course cards';
$string['showcardprogress_desc'] = 'Shows students their completion percentage on the course cards of the category listing and of their own profile. Only for courses with completion tracking.';
$string['showfullpath'] = 'Show the full path';
$string['showvisibleonly'] = 'Show visible only';
$string['student'] = 'Student';
$string['teacherscontact'] = 'Course instructors';
$string['tiktok_url'] = 'TikTok';
$string['tiktok_url_desc'] = 'Full URL to your TikTok profile.';
$string['twitter_url'] = 'Twitter / X';
$string['twitter_url_desc'] = 'Full URL to your Twitter/X profile (e.g. https://x.com/yourprofile).';
$string['viewdetails'] = 'View details';
$string['viewprofile'] = 'View profile';
$string['youtube_url'] = 'YouTube';
$string['youtube_url_desc'] = 'Full URL to your YouTube channel.';
