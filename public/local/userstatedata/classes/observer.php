<?php
// This file is part of Moodle - http://moodle.org/

namespace local_userstatedata;

defined('MOODLE_INTERNAL') || die();

require_once(__DIR__ . '/../lib.php');

/**
 * Event observer for local_userstatedata.
 */
class observer {

    /**
     * Observer for \core\event\user_created event.
     *
     * @param \core\event\user_created $event
     */
    public static function user_created(\core\event\user_created $event) {
        global $DB;
        $userid = (int)$event->objectid;
        if (!empty($_SESSION['local_userstatedata_signup_data'])) {
            $data = $_SESSION['local_userstatedata_signup_data'];
            local_userstatedata_save_user_state_data($userid, (array)$data);
            unset($_SESSION['local_userstatedata_signup_data']);
            local_userstatedata_mark_user_saved($userid);
        }

        if (!local_userstatedata_is_user_recently_saved($userid)) {
            self::process_user_profile_data($userid);
        }

        // Ensure user is assigned to configured cohort(s) for their user type & SP and above
        $userstatedata = $DB->get_record('userstatedata_complete_data', ['userid' => $userid]);
        if ($userstatedata) {
            if (!empty($userstatedata->typeofuserid) && (int)$userstatedata->typeofuserid > 0) {
                local_userstatedata_assign_user_to_type_cohorts($userid, (int)$userstatedata->typeofuserid);
            }
            if (isset($userstatedata->spabove)) {
                local_userstatedata_sync_user_spabove_cohorts($userid, (int)$userstatedata->spabove);
            }
        }
    }

    /**
     * Observer for \core\event\user_updated event.
     *
     * @param \core\event\user_updated $event
     */
    public static function user_updated(\core\event\user_updated $event) {
        $userid = (int)$event->objectid;
        if (local_userstatedata_is_user_recently_saved($userid)) {
            return;
        }
        self::process_user_profile_data($userid);
    }

    /**
     * Extract custom profile data for a user and resolve into userstatedata_complete_data.
     *
     * @param int $userid
     */
    protected static function process_user_profile_data(int $userid) {
        global $CFG, $DB;

        // 1. Direct DB query on user_info_data for maximum reliability during bulk upload
        $sql = "SELECT f.shortname, f.datatype, f.param1, d.data
                  FROM {user_info_data} d
                  JOIN {user_info_field} f ON f.id = d.fieldid
                 WHERE d.userid = :userid AND d.data IS NOT NULL AND d.data != ''";
        $infodata = $DB->get_records_sql($sql, ['userid' => $userid]);

        $rawdata = [];
        if (!empty($infodata)) {
            foreach ($infodata as $row) {
                $sname = strtolower(trim($row->shortname));
                $val = trim($row->data);

                // Decode menu custom profile fields if index was saved in d.data
                if ($row->datatype === 'menu' && is_numeric($val) && !empty($row->param1)) {
                    $options = explode("\n", $row->param1);
                    $idx = (int)$val;
                    if (isset($options[$idx])) {
                        $val = trim($options[$idx]);
                    }
                }

                if (in_array($sname, ['typeofuser', 'type_of_user', 'typeofuserid', 'user_type', 'usertype', 'type_of_user_id'])) {
                    $rawdata['typeofuser'] = $val;
                } else {
                    $rawdata[$sname] = $val;
                }
            }
        }

        // 2. Fallback to loaded profile_field_* properties on user object
        require_once($CFG->dirroot . '/user/profile/lib.php');
        $user = new \stdClass();
        $user->id = $userid;
        profile_load_data($user);

        $fields = ['typeofuser', 'type_of_user', 'typeofuserid', 'user_type', 'usertype', 'designation', 'state', 'states', 'district', 'posting', 'department', 'idtype', 'idnumber', 'mobile', 'spabove'];
        foreach ($fields as $field) {
            $prop = 'profile_field_' . $field;
            if (isset($user->$prop) && $user->$prop !== '' && empty($rawdata[$field])) {
                if (in_array($field, ['typeofuser', 'type_of_user', 'typeofuserid', 'user_type', 'usertype'])) {
                    $rawdata['typeofuser'] = $user->$prop;
                } else {
                    $rawdata[$field] = $user->$prop;
                }
            }
        }

        // 3. Fallback to Moodle core user table fields (department, phone1, idnumber)
        $userrec = $DB->get_record('user', ['id' => $userid], 'id, department, phone1, idnumber');
        if ($userrec) {
            if (!empty($userrec->department) && empty($rawdata['department'])) {
                $rawdata['department'] = trim($userrec->department);
            }
            if (!empty($userrec->phone1) && empty($rawdata['mobile'])) {
                $rawdata['mobile'] = trim($userrec->phone1);
            }
            if (!empty($userrec->idnumber) && empty($rawdata['idnumber'])) {
                $rawdata['idnumber'] = trim($userrec->idnumber);
            }
        }

        if (!empty($rawdata)) {
            local_userstatedata_resolve_and_save_user_data($userid, $rawdata);
        }

        // Always check if user has saved state data and ensure cohort assignment
        $userstatedata = $DB->get_record('userstatedata_complete_data', ['userid' => $userid]);
        if ($userstatedata) {
            if (!empty($userstatedata->typeofuserid) && (int)$userstatedata->typeofuserid > 0) {
                local_userstatedata_assign_user_to_type_cohorts($userid, (int)$userstatedata->typeofuserid);
            }
            if (isset($userstatedata->spabove)) {
                local_userstatedata_sync_user_spabove_cohorts($userid, (int)$userstatedata->spabove);
            }
        }
    }
}
