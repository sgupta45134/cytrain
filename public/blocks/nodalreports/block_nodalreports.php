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
 * Block nodalreports implementation.
 *
 * Shows report links to users with the 'nodal' role and site administrators.
 *
 * @package    block_nodalreports
 * @copyright  2026
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

class block_nodalreports extends block_base {

    /**
     * Initialize block title.
     */
    public function init(): void {
        $this->title = get_string('pluginname', 'block_nodalreports');
    }

    /**
     * Allow custom block title in instance settings.
     */
    public function specialization(): void {
        if (!empty($this->config->title)) {
            $this->title = format_string($this->config->title);
        }
    }

    /**
     * Where this block can be added.
     *
     * @return array
     */
    public function applicable_formats(): array {
        return [
            'all' => true,
        ];
    }

    /**
     * Allow multiple instances if needed.
     *
     * @return bool
     */
    public function instance_allow_multiple(): bool {
        return false;
    }

    /**
     * No global admin settings file.
     *
     * @return bool
     */
    public function has_config(): bool {
        return false;
    }

    /**
     * Check whether the given user has a role with shortname 'nodal' assigned in any context.
     *
     * @param int $userid
     * @return bool
     */
    protected function has_nodal_role(int $userid): bool {
        global $DB;

        if ($userid <= 0) {
            return false;
        }

        $sql = "SELECT 1
                  FROM {role_assignments} ra
                  JOIN {role} r ON r.id = ra.roleid
                 WHERE ra.userid = :userid
                   AND LOWER(r.shortname) = :shortname";

        return $DB->record_exists_sql($sql, [
            'userid' => $userid,
            'shortname' => 'nodal',
        ]);
    }

    /**
     * Build block content.
     *
     * @return stdClass
     */
    public function get_content() {
        global $USER;

        if ($this->content !== null) {
            return $this->content;
        }

        $this->content = new stdClass();
        $this->content->text = '';
        $this->content->footer = '';

        if (!isloggedin() || isguestuser()) {
            return $this->content;
        }

        $userid = (int) $USER->id;
        $isadmin = is_siteadmin($userid);
        $isnodal = $this->has_nodal_role($userid);

        // Only site admins and users with role shortname 'nodal' can see this block.
        if (!$isadmin && !$isnodal) {
            return $this->content;
        }

        // Links accessible to both 'nodal' role and site admin.
        $links = [
            [
                'label' => get_string('uploaduser', 'block_nodalreports'),
                'url'   => new moodle_url('/local/userstatedata/uploaduser.php'),
                'icon'  => 'fa-upload',
            ],
            [
                'label' => get_string('userreport', 'block_nodalreports'),
                'url'   => new moodle_url('/local/userstatereport/index.php'),
                'icon'  => 'fa-users',
            ],
            [
                'label' => get_string('certificatereport', 'block_nodalreports'),
                'url'   => new moodle_url('/local/userstatereport/certificate.php'),
                'icon'  => 'fa-certificate',
            ],
        ];

        // Additional links accessible only to site admin, placed below the nodal links.
        if ($isadmin) {
            $links[] = [
                'label' => get_string('allreports', 'block_nodalreports'),
                'url'   => new moodle_url('/local/monthlyreport/report_stut.php'),
                'icon'  => 'fa-bar-chart',
            ];
            $links[] = [
                'label' => get_string('loginuserdate', 'block_nodalreports'),
                'url'   => new moodle_url('/lastdayuser.php'),
                'icon'  => 'fa-sign-in',
            ];
            $links[] = [
                'label' => get_string('loginfaileddate', 'block_nodalreports'),
                'url'   => new moodle_url('/loginfailed.php'),
                'icon'  => 'fa-exclamation-triangle',
            ];
            $links[] = [
                'label' => get_string('monthlycsv', 'block_nodalreports'),
                'url'   => new moodle_url('/local/monthlyreport'),
                'icon'  => 'fa-file-text-o',
            ];
        }

        $items = [];
        foreach ($links as $item) {
            $icon = html_writer::tag('i', '', [
                'class' => 'fa ' . $item['icon'] . ' nodalreports-icon',
                'aria-hidden' => 'true',
            ]);
            $label = html_writer::tag('span', s($item['label']), ['class' => 'nodalreports-label']);
            $link = html_writer::link($item['url'], $icon . $label, [
                'class' => 'nodalreports-link',
            ]);
            $items[] = html_writer::tag('li', $link, ['class' => 'nodalreports-item']);
        }

        $this->content->text = html_writer::tag('ul', implode('', $items), [
            'class' => 'nodalreports-list list-unstyled mb-0',
        ]);

        return $this->content;
    }
}
