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
 * Settings for local_captcha plugin.
 *
 * @package   local_captcha
 * @copyright 2025 Your Name
 * @license   http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

if ($hassiteconfig) {
    $settings = new admin_settingpage('local_captcha', get_string('pluginname', 'local_captcha'));

    $settings->add(new admin_setting_configcheckbox(
        'local_captcha/enablelogin',
        get_string('enablelogin', 'local_captcha'),
        get_string('enablelogin_desc', 'local_captcha'),
        0
    ));
    $settings->add(new admin_setting_configcheckbox(
        'local_captcha/enableforgotpassword',
        get_string('enableforgotpassword', 'local_captcha'),
        get_string('enableforgotpassword_desc', 'local_captcha'),
        0
    ));

    $settings->add(new admin_setting_configcheckbox(
        'local_captcha/enablesignup',
        get_string('enablesignup', 'local_captcha'),
        get_string('enablesignup_desc', 'local_captcha'),
        0
    ));

    $ADMIN->add('localplugins', $settings);
}