<?php
// This file is part of Moodle - http://moodle.org/
//
// Library functions for local_userstatedata.

defined('MOODLE_INTERNAL') || die();

/**
 * Insert a new "type of user" record.
 *
 * @param string $type
 * @return int new id
 */
function local_userstatedata_add_type_of_user(string $type): int
{
    global $DB;
    $record = new stdClass();
    $record->type = $type;
    $record->timecreated = time();
    $record->timemodified = time();
    return $DB->insert_record('userstatedata_type_of_user', $record);
}

/**
 * Insert a new designation, linked to a type of user.
 *
 * @param string $name
 * @param int $typeofuserid
 * @return int new id
 */
function local_userstatedata_add_designation(string $name, int $typeofuserid): int
{
    global $DB;
    $record = new stdClass();
    $record->name = $name;
    $record->typeofuserid = $typeofuserid;
    $record->timecreated = time();
    $record->timemodified = time();
    return $DB->insert_record('userstatedata_designation', $record);
}

/**
 * Insert a new state, linked to a type of user.
 *
 * @param string $name
 * @param int $typeofuserid
 * @return int new id
 */
function local_userstatedata_add_state(string $name, int $typeofuserid): int
{
    global $DB;
    $record = new stdClass();
    $record->name = $name;
    $record->typeofuserid = $typeofuserid;
    $record->timecreated = time();
    $record->timemodified = time();
    return $DB->insert_record('userstatedata_states', $record);
}

/**
 * Insert a new district, linked to a state via ncrb_statesid.
 *
 * Note: mdl_userstatedata_district.statesid stores ncrb_statesid from mdl_userstatedata_states.
 *
 * @param string $name
 * @param int $statesid Moodle state id (userstatedata_states.id) or ncrb_statesid
 * @param int $ncrb_districtid
 * @return int new id
 */
function local_userstatedata_add_district(string $name, int $statesid, int $ncrb_districtid = 0): int
{
    global $DB;

    // Resolve ncrb_statesid if $statesid passed is the primary key (id) of userstatedata_states table.
    $ncrbstateid = $statesid;
    $state = $DB->get_record('userstatedata_states', ['id' => $statesid], 'ncrb_statesid');
    if ($state && !empty($state->ncrb_statesid)) {
        $ncrbstateid = (int) $state->ncrb_statesid;
    }

    $record = new stdClass();
    $record->name = $name;
    $record->statesid = $ncrbstateid;
    $record->ncrb_districtid = $ncrb_districtid;
    $record->timecreated = time();
    $record->timemodified = time();
    return $DB->insert_record('userstatedata_district', $record);
}

/**
 * Insert a new posting, linked to a district via ncrb_districtid.
 *
 * @param string $name
 * @param int $districtid Stores ncrb_districtid in userstatedata_posting.districtid
 * @return int new id
 */
function local_userstatedata_add_posting(string $name, int $districtid): int
{
    global $DB;
    $record = new stdClass();
    $record->name = $name;
    $record->districtid = $districtid;
    $record->timecreated = time();
    $record->timemodified = time();
    return $DB->insert_record('userstatedata_posting', $record);
}

/**
 * Get all types of user.
 *
 * @return array
 */
function local_userstatedata_get_types_of_user(): array
{
    global $DB;
    return $DB->get_records('userstatedata_type_of_user', null, 'type ASC');
}

/**
 * Get all designations linked to a given type of user.
 *
 * @param int $typeofuserid
 * @return array
 */
function local_userstatedata_get_designations(int $typeofuserid): array
{
    global $DB;
    return $DB->get_records('userstatedata_designation', ['typeofuserid' => $typeofuserid], 'name ASC');
}

/**
 * Get all states linked to a given type of user.
 *
 * If state records exist in mdl_userstatedata_states for the given typeofuserid,
 * return those state records. Otherwise, return state records belonging to typeofuserid = 1.
 *
 * @param int $typeofuserid
 * @return array
 */
function local_userstatedata_get_states(int $typeofuserid): array
{
    global $DB;

    if ($typeofuserid > 0) {
        $states = $DB->get_records('userstatedata_states', ['typeofuserid' => $typeofuserid], 'name ASC');
        if (!empty($states)) {
            return $states;
        }
    }

    return $DB->get_records('userstatedata_states', ['typeofuserid' => 1], 'name ASC');
}

/**
 * Get all districts linked to a given state.
 *
 * Note: mdl_userstatedata_district.statesid stores ncrb_statesid from mdl_userstatedata_states.
 *
 * @param int $statesid Moodle state id (userstatedata_states.id) or ncrb_statesid
 * @return array
 */
function local_userstatedata_get_districts(int $statesid): array
{
    global $DB;

    // Resolve ncrb_statesid if $statesid passed is the primary key (id) of userstatedata_states table.
    $ncrbstateid = $statesid;
    $state = $DB->get_record('userstatedata_states', ['id' => $statesid], 'ncrb_statesid');
    if ($state && !empty($state->ncrb_statesid)) {
        $ncrbstateid = (int) $state->ncrb_statesid;
    }

    return $DB->get_records('userstatedata_district', ['statesid' => $ncrbstateid], 'name ASC');
}

/**
 * Get all postings linked to a given district.
 *
 * Note: mdl_userstatedata_posting.districtid stores ncrb_districtid from mdl_userstatedata_district.
 *
 * @param int $districtid Moodle district id (userstatedata_district.id) or ncrb_districtid
 * @return array
 */
function local_userstatedata_get_postings(int $districtid): array
{
    global $DB;

    // Resolve ncrb_districtid if $districtid passed is the primary key (id) of userstatedata_district table.
    $ncrbdistrictid = $districtid;
    $district = $DB->get_record('userstatedata_district', ['id' => $districtid], 'ncrb_districtid');
    if ($district && !empty($district->ncrb_districtid)) {
        $ncrbdistrictid = (int) $district->ncrb_districtid;
    }

    return $DB->get_records('userstatedata_posting', ['districtid' => $ncrbdistrictid], 'name ASC');
}

/**
 * Insert a new department, linked to a type of user.
 *
 * @param string $name
 * @param int $typeofuserid
 * @return int new id
 */
function local_userstatedata_add_department(string $name, int $typeofuserid): int
{
    global $DB;
    $record = new stdClass();
    $record->name = $name;
    $record->typeofuserid = $typeofuserid;
    $record->timecreated = time();
    $record->timemodified = time();
    return $DB->insert_record('userstatedata_department', $record);
}

/**
 * Get all departments linked to a given type of user.
 *
 * @param int $typeofuserid
 * @return array
 */
function local_userstatedata_get_departments(int $typeofuserid): array
{
    global $DB;
    if ($typeofuserid <= 0) {
        return [];
    }
    return $DB->get_records('userstatedata_department', ['typeofuserid' => $typeofuserid], 'name ASC');
}

/**
 * Check if department records exist for a given type of user.
 *
 * @param int $typeofuserid
 * @return bool
 */
function local_userstatedata_has_departments(int $typeofuserid): bool
{
    global $DB;
    if ($typeofuserid <= 0) {
        return false;
    }
    return $DB->record_exists('userstatedata_department', ['typeofuserid' => $typeofuserid]);
}

/**
 * Mark a user as saved in local_userstatedata during the current HTTP request.
 *
 * @param int $userid
 */
function local_userstatedata_mark_user_saved(int $userid): void
{
    global $LOCAL_USERSTATEDATA_SAVED_USERS;
    if (!is_array($LOCAL_USERSTATEDATA_SAVED_USERS)) {
        $LOCAL_USERSTATEDATA_SAVED_USERS = [];
    }
    $LOCAL_USERSTATEDATA_SAVED_USERS[$userid] = true;
}

/**
 * Check if a user was saved in local_userstatedata during the current HTTP request.
 *
 * @param int $userid
 * @return bool
 */
function local_userstatedata_is_user_recently_saved(int $userid): bool
{
    global $LOCAL_USERSTATEDATA_SAVED_USERS;
    return !empty($LOCAL_USERSTATEDATA_SAVED_USERS[$userid]);
}

/**
 * Synchronize state data selections into Moodle's user_info_data custom profile fields.
 * (Disabled: Data is saved exclusively in userstatedata_complete_data).
 *
 * @param int $userid
 * @param stdClass $record
 */
function local_userstatedata_sync_user_info_data(int $userid, stdClass $record): void
{
    // Disabled: Data is stored exclusively in userstatedata_complete_data.
    return;
}

/**
 * Save (insert or update) a user's state data selection in userstatedata_complete_data.
 *
 * @param int $userid Moodle user id
 * @param array $data Associative array containing form submission values
 * @return int the id of the userstatedata_complete_data record
 */
function local_userstatedata_save_user_state_data(int $userid, array $data): int
{
    global $DB;

    $existing = $DB->get_record('userstatedata_complete_data', ['userid' => $userid]);
    $oldtypeofuserid = ($existing && !empty($existing->typeofuserid)) ? (int)$existing->typeofuserid : 0;
    $record = $existing ?: new stdClass();

    $record->userid = $userid;

    // Type of user: if 'other' or 0, set ID to 0 and store text value
    if (array_key_exists('typeofuserid', $data) && $data['typeofuserid'] !== '' && $data['typeofuserid'] !== null) {
        $typeval = $data['typeofuserid'];
        if ($typeval === 'other' || (is_numeric($typeval) && (int) $typeval === 0)) {
            $record->typeofuserid = 0;
            $record->typeofuserothervalue = !empty($data['typeofuserothervalue']) ? trim($data['typeofuserothervalue']) : ($record->typeofuserothervalue ?? null);
        } else if (is_numeric($typeval) && (int)$typeval > 0) {
            $record->typeofuserid = (int) $typeval;
            $record->typeofuserothervalue = !empty($data['typeofuserothervalue']) ? trim($data['typeofuserothervalue']) : null;
        }
    } else if (!empty($data['typeofuserothervalue'])) {
        $record->typeofuserid = 0;
        $record->typeofuserothervalue = trim($data['typeofuserothervalue']);
    }

    // Designation: if 'other' or 0, set ID to 0 and store text value
    if (array_key_exists('designationid', $data) && $data['designationid'] !== '' && $data['designationid'] !== null) {
        $desigval = $data['designationid'];
        if ($desigval === 'other' || (is_numeric($desigval) && (int) $desigval === 0)) {
            $record->designationid = 0;
            $record->designationothervalue = !empty($data['designationothervalue']) ? trim($data['designationothervalue']) : ($record->designationothervalue ?? null);
        } else if (is_numeric($desigval) && (int)$desigval > 0) {
            $record->designationid = (int) $desigval;
            $record->designationothervalue = !empty($data['designationothervalue']) ? trim($data['designationothervalue']) : null;
        }
    } else if (!empty($data['designationothervalue'])) {
        $record->designationid = 0;
        $record->designationothervalue = trim($data['designationothervalue']);
    }

    // State: if 'other' or 0, set ID to 0 and store text value
    if (array_key_exists('statesid', $data) && $data['statesid'] !== '' && $data['statesid'] !== null) {
        $stateval = $data['statesid'];
        if ($stateval === 'other' || (is_numeric($stateval) && (int) $stateval === 0)) {
            $record->statesid = 0;
            $record->statesothervalue = !empty($data['statesothervalue']) ? trim($data['statesothervalue']) : ($record->statesothervalue ?? null);
        } else if (is_numeric($stateval) && (int)$stateval > 0) {
            $record->statesid = (int) $stateval;
            $record->statesothervalue = !empty($data['statesothervalue']) ? trim($data['statesothervalue']) : null;
        }
    } else if (!empty($data['statesothervalue'])) {
        $record->statesid = 0;
        $record->statesothervalue = trim($data['statesothervalue']);
    }

    // District: if 'other' or 0, set ID to 0 and store text value
    if (array_key_exists('districtid', $data) && $data['districtid'] !== '' && $data['districtid'] !== null) {
        $distval = $data['districtid'];
        if ($distval === 'other' || (is_numeric($distval) && (int) $distval === 0)) {
            $record->districtid = 0;
            $record->districtothervalue = !empty($data['districtothervalue']) ? trim($data['districtothervalue']) : ($record->districtothervalue ?? null);
        } else if (is_numeric($distval) && (int)$distval > 0) {
            $valid = true;
            if (!empty($record->statesid) && (int)$record->statesid > 0) {
                $st = $DB->get_record('userstatedata_states', ['id' => (int)$record->statesid]);
                $distrec = $DB->get_record('userstatedata_district', ['id' => (int)$distval]);
                if ($st && !empty($st->ncrb_statesid) && $distrec) {
                    if ((int)$distrec->statesid !== (int)$st->ncrb_statesid) {
                        $valid = false;
                        $record->districtid = 0;
                        $record->districtothervalue = !empty($data['districtothervalue']) ? trim($data['districtothervalue']) : $distrec->name;
                    }
                }
            }
            if ($valid) {
                $record->districtid = (int) $distval;
                $record->districtothervalue = !empty($data['districtothervalue']) ? trim($data['districtothervalue']) : null;
            }
        }
    } else if (!empty($data['districtothervalue'])) {
        $record->districtid = 0;
        $record->districtothervalue = trim($data['districtothervalue']);
    }

    // Posting: if 'other' or 0, set ID to 0 and store text value
    if (array_key_exists('postingid', $data) && $data['postingid'] !== '' && $data['postingid'] !== null) {
        $postval = $data['postingid'];
        if ($postval === 'other' || (is_numeric($postval) && (int) $postval === 0)) {
            $record->postingid = 0;
            $record->postingothervalue = !empty($data['postingothervalue']) ? trim($data['postingothervalue']) : ($record->postingothervalue ?? null);
        } else if (is_numeric($postval) && (int)$postval > 0) {
            $valid = true;
            if (!empty($record->districtid) && (int)$record->districtid > 0) {
                $dtrec = $DB->get_record('userstatedata_district', ['id' => (int)$record->districtid]);
                $postrec = $DB->get_record('userstatedata_posting', ['id' => (int)$postval]);
                if ($dtrec && !empty($dtrec->ncrb_districtid) && $postrec) {
                    if ((int)$postrec->districtid !== (int)$dtrec->ncrb_districtid) {
                        $valid = false;
                        $record->postingid = 0;
                        $record->postingothervalue = !empty($data['postingothervalue']) ? trim($data['postingothervalue']) : $postrec->name;
                    }
                }
            } else {
                $valid = false;
                $postrec = $DB->get_record('userstatedata_posting', ['id' => (int)$postval]);
                $record->postingid = 0;
                $record->postingothervalue = !empty($data['postingothervalue']) ? trim($data['postingothervalue']) : ($postrec ? $postrec->name : (string)$postval);
            }
            if ($valid) {
                $record->postingid = (int) $postval;
                $record->postingothervalue = !empty($data['postingothervalue']) ? trim($data['postingothervalue']) : null;
            }
        }
    } else if (!empty($data['postingothervalue'])) {
        $record->postingid = 0;
        $record->postingothervalue = trim($data['postingothervalue']);
    }

    // Department: handle departmentid dropdown, departmentothervalue, and core department field
    $deptval = $data['departmentid'] ?? $data['deartmentid'] ?? $data['departementid'] ?? null;
    $deptotherval = !empty($data['departmentothervalue']) ? trim($data['departmentothervalue']) : (!empty($data['departementothervalue']) ? trim($data['departementothervalue']) : null);
    if (empty($deptotherval) && !empty($data['department']) && !is_numeric($data['department'])) {
        $deptotherval = trim($data['department']);
    }

    if ($deptval === 'other' || (is_numeric($deptval) && (int) $deptval === 0)) {
        $record->departmentid = 0;
        $record->departementid = 0;
        $record->departmentothervalue = $deptotherval ?: ($record->departmentothervalue ?? $record->departementothervalue ?? null);
        $record->departementothervalue = $record->departmentothervalue;
    } else if (!empty($deptval) && is_numeric($deptval) && (int)$deptval > 0) {
        $record->departmentid = (int)$deptval;
        $record->departementid = (int)$deptval;
        $record->departmentothervalue = null;
        $record->departementothervalue = null;
    } else if (!empty($data['department'])) {
        $rawdept = trim($data['department']);
        $touid = !empty($record->typeofuserid) ? (int)$record->typeofuserid : 0;
        $deptobj = null;
        if ($touid > 0) {
            $deptobj = $DB->get_record_select('userstatedata_department', 'LOWER(TRIM(name)) = LOWER(TRIM(:name)) AND typeofuserid = :touid', ['name' => $rawdept, 'touid' => $touid]);
        }
        if (!$deptobj) {
            $deptobj = $DB->get_record_select('userstatedata_department', 'LOWER(TRIM(name)) = LOWER(TRIM(:name))', ['name' => $rawdept]);
        }
        if ($deptobj) {
            $record->departmentid = (int)$deptobj->id;
            $record->departementid = (int)$deptobj->id;
            $record->departmentothervalue = null;
            $record->departementothervalue = null;
        } else {
            $record->departmentid = 0;
            $record->departementid = 0;
            $record->departmentothervalue = $rawdept;
            $record->departementothervalue = $rawdept;
        }
    } else if ($deptotherval !== null && $deptotherval !== '') {
        $record->departmentid = 0;
        $record->departementid = 0;
        $record->departmentothervalue = $deptotherval;
        $record->departementothervalue = $deptotherval;
    }

    // ID Type, ID Number, Mobile Number
    if (!empty($data['idtype'])) {
        $record->idtype = trim($data['idtype']);
    }
    if (!empty($data['idnumber'])) {
        $record->idnumber = trim($data['idnumber']);
    }
    if (!empty($data['mobile'])) {
        $record->mobile = trim($data['mobile']);
    } else if (!empty($data['phone1'])) {
        $record->mobile = trim($data['phone1']);
    }

    // Construct DB record matching exact XMLDB table schema columns
    $dbrecord = new stdClass();
    if ($existing && !empty($existing->id)) {
        $dbrecord->id = $existing->id;
    }
    $dbrecord->userid = $userid;
    $dbrecord->typeofuserid = $record->typeofuserid ?? null;
    $dbrecord->typeofuserothervalue = $record->typeofuserothervalue ?? null;
    $dbrecord->designationid = $record->designationid ?? null;
    $dbrecord->designationothervalue = $record->designationothervalue ?? null;
    $dbrecord->statesid = $record->statesid ?? null;
    $dbrecord->statesothervalue = $record->statesothervalue ?? null;
    $dbrecord->districtid = $record->districtid ?? null;
    $dbrecord->districtothervalue = $record->districtothervalue ?? null;
    $dbrecord->postingid = $record->postingid ?? null;
    $dbrecord->postingothervalue = $record->postingothervalue ?? null;

    $deptid_final = $record->departmentid ?? $record->departementid ?? $record->deartmentid ?? null;
    $deptother_final = $record->departmentothervalue ?? $record->departementothervalue ?? null;
    $dbrecord->departmentid = $deptid_final;
    $dbrecord->departementid = $deptid_final;
    $dbrecord->departmentothervalue = $deptother_final;
    $dbrecord->departementothervalue = $deptother_final;

    $dbrecord->idtype = $record->idtype ?? null;
    $dbrecord->idnumber = $record->idnumber ?? null;
    $dbrecord->mobile = $record->mobile ?? null;
    $dbrecord->timemodified = time();

    if ($existing && !empty($existing->id)) {
        $DB->update_record('userstatedata_complete_data', $dbrecord);
        $recordid = $dbrecord->id;
    } else {
        $dbrecord->timecreated = time();
        $recordid = $DB->insert_record('userstatedata_complete_data', $dbrecord);
    }

    // Mark as saved for current request to prevent event observer from overwriting
    local_userstatedata_mark_user_saved($userid);

    // Sync idnumber, mobile (as phone1), and department to Moodle core user record
    if ($userid > 0) {
        $userrec = new stdClass();
        $userrec->id = $userid;
        $touched = false;
        if (!empty($dbrecord->idnumber)) {
            $userrec->idnumber = $dbrecord->idnumber;
            $touched = true;
        }
        if (!empty($dbrecord->mobile)) {
            $userrec->phone1 = $dbrecord->mobile;
            $touched = true;
        }

        $depttext = null;
        $saveddeptid = $dbrecord->departementid ?? $dbrecord->departmentid ?? null;
        $saveddeptother = $dbrecord->departementothervalue ?? $dbrecord->departmentothervalue ?? null;
        if (!empty($saveddeptid) && (int)$saveddeptid > 0) {
            $depttext = $DB->get_field('userstatedata_department', 'name', ['id' => (int)$saveddeptid]);
        } else if (!empty($saveddeptother)) {
            $depttext = $saveddeptother;
        }
        if ($depttext !== null && $depttext !== '') {
            $userrec->department = $depttext;
            $touched = true;
        }

        if ($touched) {
            $DB->update_record('user', $userrec);
        }
    }

    // Auto-assign user to configured system cohort(s) for their user type and handle cohort migration if user type changed
    $newtypeofuserid = !empty($dbrecord->typeofuserid) ? (int)$dbrecord->typeofuserid : 0;
    if ($userid > 0) {
        if ($oldtypeofuserid > 0 && $oldtypeofuserid != $newtypeofuserid) {
            local_userstatedata_remove_user_from_old_type_cohorts($userid, $oldtypeofuserid, $newtypeofuserid);
        }
        if ($newtypeofuserid > 0) {
            local_userstatedata_assign_user_to_type_cohorts($userid, $newtypeofuserid);
        }
    }

    return $recordid;
}

/**
 * Remove a user from cohorts mapped to an old type of user if they are no longer mapped to those cohorts.
 *
 * @param int $userid
 * @param int $oldtypeofuserid
 * @param int $newtypeofuserid
 */
function local_userstatedata_remove_user_from_old_type_cohorts(int $userid, int $oldtypeofuserid, int $newtypeofuserid): void
{
    global $DB, $CFG;

    if ($userid <= 0 || $oldtypeofuserid <= 0) {
        return;
    }

    $oldconfig = get_config('local_userstatedata', 'user_type_cohorts_' . $oldtypeofuserid);
    if ($oldconfig === false || $oldconfig === null) {
        $oldconfig = get_config('local_userstatedata', 'user_type_groups_' . $oldtypeofuserid);
    }
    if (empty($oldconfig)) {
        return;
    }
    $oldcohortids = array_filter(array_map('intval', explode(',', $oldconfig)));

    $newcohortids = [];
    if ($newtypeofuserid > 0) {
        $newconfig = get_config('local_userstatedata', 'user_type_cohorts_' . $newtypeofuserid);
        if ($newconfig === false || $newconfig === null) {
            $newconfig = get_config('local_userstatedata', 'user_type_groups_' . $newtypeofuserid);
        }
        if (!empty($newconfig)) {
            $newcohortids = array_filter(array_map('intval', explode(',', $newconfig)));
        }
    }

    require_once($CFG->dirroot . '/cohort/lib.php');

    foreach ($oldcohortids as $ocid) {
        if ($ocid > 0 && !in_array($ocid, $newcohortids)) {
            if (cohort_is_member($ocid, $userid)) {
                cohort_remove_member($ocid, $userid);
            }
        }
    }
}

/**
 * Alias for backward compatibility: remove user from old type cohorts.
 */
function local_userstatedata_remove_user_from_old_type_groups(int $userid, int $oldtypeofuserid, int $newtypeofuserid): void
{
    local_userstatedata_remove_user_from_old_type_cohorts($userid, $oldtypeofuserid, $newtypeofuserid);
}

/**
 * Intelligently resolve raw text or numeric user type input into a valid typeofuserid from userstatedata_type_of_user table.
 *
 * @param string|int $rawtype
 * @return int User type ID, or 0 if unresolvable
 */
function local_userstatedata_resolve_type_of_user($rawtype): int
{
    global $DB;

    $rawtype = trim((string)$rawtype);
    if ($rawtype === '') {
        return 0;
    }

    $alltypes = $DB->get_records('userstatedata_type_of_user');
    if (empty($alltypes)) {
        return 0;
    }

    // 1. Direct numeric ID match if it matches an existing ID in userstatedata_type_of_user
    if (is_numeric($rawtype) && (int)$rawtype > 0) {
        $targetid = (int)$rawtype;
        if (isset($alltypes[$targetid])) {
            return $targetid;
        }
    }

    // 2. Exact match (case insensitive, trimmed)
    foreach ($alltypes as $typeobj) {
        if (strcasecmp(trim($typeobj->type), $rawtype) === 0) {
            return (int)$typeobj->id;
        }
    }

    // 3. Match ignoring spaces, dots, slashes, hyphens, and special characters
    $cleaninput = strtolower(preg_replace('/[^a-zA-Z0-9]/', '', $rawtype));
    foreach ($alltypes as $typeobj) {
        $cleantype = strtolower(preg_replace('/[^a-zA-Z0-9]/', '', $typeobj->type));
        if ($cleaninput === $cleantype) {
            return (int)$typeobj->id;
        }
    }

    // 4. Keyword / Alias matching in strict priority order to avoid cross-matches
    // Rule A: CPO / CAPF / Central Armed Police Forces (MUST be before Police rule!)
    if (strpos($cleaninput, 'capf') !== false || strpos($cleaninput, 'cpo') !== false || strpos($cleaninput, 'centralarmed') !== false) {
        foreach ($alltypes as $typeobj) {
            $name = strtolower($typeobj->type);
            if (strpos($name, 'capf') !== false || strpos($name, 'cpo') !== false) {
                return (int)$typeobj->id;
            }
        }
    }

    // Rule B: Central Govt / Central Government
    if (strpos($cleaninput, 'centralgovt') !== false || strpos($cleaninput, 'centralgovernment') !== false || (strpos($cleaninput, 'central') !== false && strpos($cleaninput, 'police') === false && strpos($cleaninput, 'capf') === false)) {
        foreach ($alltypes as $typeobj) {
            $name = strtolower($typeobj->type);
            if (strpos($name, 'central') !== false && strpos($name, 'police') === false && strpos($name, 'capf') === false) {
                return (int)$typeobj->id;
            }
        }
    }

    // Rule C: Forensic / Forensic Department
    if (strpos($cleaninput, 'forensic') !== false) {
        foreach ($alltypes as $typeobj) {
            $name = strtolower($typeobj->type);
            if (strpos($name, 'forensic') !== false) {
                return (int)$typeobj->id;
            }
        }
    }

    // Rule D: Judiciary / Prosecution
    if (strpos($cleaninput, 'judiciary') !== false || strpos($cleaninput, 'prosecution') !== false) {
        foreach ($alltypes as $typeobj) {
            $name = strtolower($typeobj->type);
            if (strpos($name, 'judiciary') !== false || strpos($name, 'prosecution') !== false) {
                return (int)$typeobj->id;
            }
        }
    }

    // Rule E: Govt Teacher / Teacher
    if (strpos($cleaninput, 'teacher') !== false) {
        foreach ($alltypes as $typeobj) {
            $name = strtolower($typeobj->type);
            if (strpos($name, 'teacher') !== false) {
                return (int)$typeobj->id;
            }
        }
    }

    // Rule F: State / UT Police / Police
    if (strpos($cleaninput, 'police') !== false || strpos($cleaninput, 'state') !== false || strpos($cleaninput, 'ut') !== false) {
        foreach ($alltypes as $typeobj) {
            $name = strtolower($typeobj->type);
            if (strpos($name, 'police') !== false || strpos($name, 'state') !== false) {
                return (int)$typeobj->id;
            }
        }
    }

    // Rule G: Others / Other
    if (strpos($cleaninput, 'other') !== false) {
        foreach ($alltypes as $typeobj) {
            $name = strtolower($typeobj->type);
            if (strpos($name, 'other') !== false) {
                return (int)$typeobj->id;
            }
        }
    }

    return 0;
}

/**
 * Ensure a user is enrolled in a course so they can be added to course groups.
 *
 * @param int $courseid
 * @param int $userid
 * @return bool
 */
function local_userstatedata_enrol_user_in_course(int $courseid, int $userid): bool
{
    global $DB, $CFG;

    require_once($CFG->dirroot . '/lib/enrollib.php');
    require_once($CFG->dirroot . '/lib/accesslib.php');

    if ($courseid <= 0 || $userid <= 0) {
        return false;
    }

    $context = context_course::instance($courseid);

    // Get student role ID (defaults to 5 if not found)
    $studentrole = $DB->get_record('role', ['shortname' => 'student']);
    $studentroleid = $studentrole ? (int)$studentrole->id : 5;

    try {
        $manualplugin = enrol_get_plugin('manual');
        if ($manualplugin) {
            $instance = $DB->get_record('enrol', ['courseid' => $courseid, 'enrol' => 'manual']);
            if (!$instance) {
                $course = $DB->get_record('course', ['id' => $courseid]);
                if ($course) {
                    $instanceid = $manualplugin->add_default_instance($course);
                    $instance = $DB->get_record('enrol', ['id' => $instanceid]);
                }
            } else if ($instance->status != ENROL_INSTANCE_ENABLED) {
                $instance->status = ENROL_INSTANCE_ENABLED;
                $DB->update_record('enrol', $instance);
            }
            if ($instance) {
                $manualplugin->enrol_user($instance, $userid, $studentroleid);
            }
        }

        if (!is_enrolled($context, $userid)) {
            enrol_try_internal_enrol($courseid, $userid, $studentroleid);
        }
    } catch (\Throwable $e) {
        // Catch any email or messaging processor errors during course enrolment
    }

    // Ensure student role is assigned in course context
    if (is_enrolled($context, $userid)) {
        if (!$DB->record_exists('role_assignments', ['userid' => $userid, 'contextid' => $context->id, 'roleid' => $studentroleid])) {
            try {
                role_assign($studentroleid, $userid, $context->id);
            } catch (\Throwable $e) {
                // Ignore if already assigned or role assignment exception
            }
        }
    }

    return is_enrolled($context, $userid);
}

/**
 * Assign a user to system cohort(s) configured for their type of user in local_userstatedata settings.
 *
 * @param int $userid Moodle user ID
 * @param int $typeofuserid User type ID from userstatedata_type_of_user table
 * @return bool True if assigned or no cohorts configured
 */
function local_userstatedata_assign_user_to_type_cohorts(int $userid, int $typeofuserid): bool
{
    global $DB, $CFG;

    if ($userid <= 0 || $typeofuserid <= 0) {
        return false;
    }

    $configval = get_config('local_userstatedata', 'user_type_cohorts_' . $typeofuserid);
    if ($configval === false || $configval === null) {
        $configval = get_config('local_userstatedata', 'user_type_groups_' . $typeofuserid);
    }

    if (empty($configval)) {
        return true;
    }

    $cohortids = array_filter(array_map('intval', explode(',', $configval)));
    if (empty($cohortids)) {
        return true;
    }

    require_once($CFG->dirroot . '/cohort/lib.php');

    foreach ($cohortids as $cohortid) {
        if ($cohortid <= 0) {
            continue;
        }

        if (!$DB->record_exists('cohort', ['id' => $cohortid])) {
            continue;
        }

        // Add user to system cohort if not already a member
        if (!cohort_is_member($cohortid, $userid)) {
            cohort_add_member($cohortid, $userid);
        }
    }

    return true;
}

/**
 * Alias for backward compatibility: assign user to type cohorts.
 */
function local_userstatedata_assign_user_to_type_groups(int $userid, int $typeofuserid): bool
{
    return local_userstatedata_assign_user_to_type_cohorts($userid, $typeofuserid);
}

/**
 * Sync all existing users with their configured type cohorts.
 *
 * @param int $typeofuserid Optional user type ID to filter, 0 for all.
 */
function local_userstatedata_sync_all_users_to_type_cohorts(int $typeofuserid = 0): void
{
    global $DB;

    // 1. Sync users with user_info_data profile fields if complete_data is missing or unmapped
    $sql = "SELECT d.userid, d.data
              FROM {user_info_data} d
              JOIN {user_info_field} f ON f.id = d.fieldid
             WHERE f.shortname IN ('typeofuser', 'type_of_user', 'typeofuserid', 'user_type')
               AND d.data IS NOT NULL AND d.data != ''";
    $infoids = $DB->get_records_sql($sql);
    if (!empty($infoids)) {
        foreach ($infoids as $info) {
            $resolvedid = local_userstatedata_resolve_type_of_user($info->data);
            if ($resolvedid > 0) {
                $existing = $DB->get_record('userstatedata_complete_data', ['userid' => $info->userid]);
                if (!$existing) {
                    local_userstatedata_save_user_state_data((int)$info->userid, ['typeofuserid' => $resolvedid]);
                } else if (empty($existing->typeofuserid) || (int)$existing->typeofuserid <= 0) {
                    $existing->typeofuserid = $resolvedid;
                    $DB->update_record('userstatedata_complete_data', $existing);
                    local_userstatedata_assign_user_to_type_cohorts((int)$info->userid, $resolvedid);
                }
            }
        }
    }

    // 2. Sync all userstatedata_complete_data records
    $records = $DB->get_records('userstatedata_complete_data');
    if (empty($records)) {
        return;
    }

    foreach ($records as $r) {
        $typeid = (int) $r->typeofuserid;
        if ($typeid <= 0 && !empty($r->typeofuserothervalue)) {
            $resolvedid = local_userstatedata_resolve_type_of_user($r->typeofuserothervalue);
            if ($resolvedid > 0) {
                $typeid = $resolvedid;
                $DB->set_field('userstatedata_complete_data', 'typeofuserid', $typeid, ['id' => $r->id]);
            }
        }

        if ($typeid > 0) {
            if ($typeofuserid === 0 || $typeofuserid === $typeid) {
                local_userstatedata_assign_user_to_type_cohorts((int) $r->userid, $typeid);
            }
        }
    }
}

/**
 * Alias for backward compatibility: sync all users to type cohorts.
 */
function local_userstatedata_sync_all_users_to_type_groups(int $typeofuserid = 0): void
{
    local_userstatedata_sync_all_users_to_type_cohorts($typeofuserid);
}

/**
 * Ensure user profile fields exist in Moodle core user_info_field table for bulk CSV user upload mapping.
 * (Disabled: Data is saved exclusively in userstatedata_complete_data).
 */
function local_userstatedata_ensure_profile_fields(): void
{
    // Disabled: Do not create Moodle core custom profile fields in user_info_field.
    return;
}

/**
 * Resolve raw text/ID inputs for state data fields from bulk CSV / API and save into userstatedata_complete_data.
 * If a text value is not found in the respective lookup table, it is stored in the corresponding *othervalue column.
 *
 * @param int $userid Moodle user id
 * @param array $rawdata Associative array of raw field values from CSV or profile fields
 * @return int the id of the userstatedata_complete_data record
 */
function local_userstatedata_resolve_and_save_user_data(int $userid, array $rawdata): int
{
    global $DB;

    // 1. Type of user lookup
    $rawtype = trim($rawdata['typeofuser'] ?? $rawdata['profile_field_typeofuser'] ?? $rawdata['type_of_user'] ?? $rawdata['profile_field_type_of_user'] ?? $rawdata['typeofuserid'] ?? '');

    // Fallback to DB query on user_info_data if rawtype was not passed in rawdata array
    if ($rawtype === '' && $userid > 0) {
        $sql = "SELECT f.shortname, f.datatype, f.param1, d.data
                  FROM {user_info_data} d
                  JOIN {user_info_field} f ON f.id = d.fieldid
                 WHERE d.userid = :userid 
                   AND f.shortname IN ('typeofuser', 'type_of_user', 'typeofuserid', 'user_type', 'usertype', 'type_of_user_id')
                   AND d.data IS NOT NULL AND d.data != ''";
        $row = $DB->get_record_sql($sql, ['userid' => $userid]);
        if ($row) {
            $rawtype = trim($row->data);
            if ($row->datatype === 'menu' && is_numeric($rawtype) && !empty($row->param1)) {
                $options = explode("\n", $row->param1);
                $idx = (int)$rawtype;
                if (isset($options[$idx])) {
                    $rawtype = trim($options[$idx]);
                }
            }
        }
    }

    $typeofuserid = null;
    $typeofuserothervalue = null;
    if ($rawtype !== '') {
        $resolvedid = local_userstatedata_resolve_type_of_user($rawtype);
        if ($resolvedid > 0) {
            $typeofuserid = $resolvedid;
            $typeofuserothervalue = null;
        } else {
            $typeofuserid = 0;
            $typeofuserothervalue = $rawtype;
        }
    }

    // 2. Designation lookup
    $rawdesig = trim($rawdata['designation'] ?? $rawdata['profile_field_designation'] ?? $rawdata['designationid'] ?? '');
    $designationid = null;
    $designationothervalue = null;
    if ($rawdesig !== '') {
        if (is_numeric($rawdesig) && (int) $rawdesig > 0) {
            $d = $DB->get_record('userstatedata_designation', ['id' => (int) $rawdesig]);
            if ($d) {
                $designationid = (int) $d->id;
            }
        }
        if (!$designationid) {
            $params = ['name' => $rawdesig];
            $sql = 'LOWER(TRIM(name)) = LOWER(TRIM(:name))';
            if ($typeofuserid && $typeofuserid > 0) {
                $sql .= ' AND typeofuserid = :typeofuserid';
                $params['typeofuserid'] = $typeofuserid;
            }
            $d = $DB->get_record_select('userstatedata_designation', $sql, $params);
            if (!$d && isset($params['typeofuserid'])) {
                $d = $DB->get_record_select('userstatedata_designation', 'LOWER(TRIM(name)) = LOWER(TRIM(:name))', ['name' => $rawdesig]);
            }
            if ($d) {
                $designationid = (int) $d->id;
            } else {
                $designationid = 0;
                $designationothervalue = $rawdesig;
            }
        }
    }
    if (!empty($rawdata['designationothervalue'])) {
        $designationid = 0;
        $designationothervalue = trim($rawdata['designationothervalue']);
    }

    // 3. State / UT lookup
    $rawstate = trim($rawdata['state'] ?? $rawdata['states'] ?? $rawdata['profile_field_state'] ?? $rawdata['profile_field_states'] ?? $rawdata['statesid'] ?? '');
    $statesid = null;
    $statesothervalue = null;
    if ($rawstate !== '') {
        if (is_numeric($rawstate) && (int) $rawstate > 0) {
            $s = $DB->get_record('userstatedata_states', ['id' => (int) $rawstate]);
            if (!$s) {
                $s = $DB->get_record('userstatedata_states', ['ncrb_statesid' => (int) $rawstate]);
            }
            if ($s) {
                $statesid = (int) $s->id;
            }
        }
        if (!$statesid) {
            $s = $DB->get_record_select('userstatedata_states', 'LOWER(TRIM(name)) = LOWER(TRIM(:name))', ['name' => $rawstate]);
            if ($s) {
                $statesid = (int) $s->id;
            } else {
                $statesid = 0;
                $statesothervalue = $rawstate;
            }
        }
    }
    if (!empty($rawdata['statesothervalue'])) {
        $statesid = 0;
        $statesothervalue = trim($rawdata['statesothervalue']);
    }

    // 4. District lookup
    $rawdist = trim($rawdata['district'] ?? $rawdata['profile_field_district'] ?? $rawdata['districtid'] ?? '');
    $districtid = null;
    $districtothervalue = null;

    $ncrbstateid = null;
    if ($statesid && $statesid > 0) {
        $st = $DB->get_record('userstatedata_states', ['id' => $statesid]);
        if ($st && isset($st->ncrb_statesid) && $st->ncrb_statesid !== '' && $st->ncrb_statesid !== null) {
            $ncrbstateid = (int) $st->ncrb_statesid;
        }
    }

    if ($rawdist !== '') {
        $matched_dist = null;
        if (is_numeric($rawdist) && (int) $rawdist > 0) {
            $matched_dist = $DB->get_record('userstatedata_district', ['id' => (int) $rawdist]);
            if (!$matched_dist) {
                $matched_dist = $DB->get_record('userstatedata_district', ['ncrb_districtid' => (int) $rawdist]);
            }
        }
        if (!$matched_dist) {
            if ($ncrbstateid !== null) {
                $matched_dist = $DB->get_record_select('userstatedata_district',
                    'LOWER(TRIM(name)) = LOWER(TRIM(:name)) AND statesid = :statesid',
                    ['name' => $rawdist, 'statesid' => $ncrbstateid]
                );
            } else {
                $matched_dist = $DB->get_record_select('userstatedata_district',
                    'LOWER(TRIM(name)) = LOWER(TRIM(:name))',
                    ['name' => $rawdist]
                );
            }
        }

        if ($matched_dist) {
            $dist_state_id = (int)$matched_dist->statesid;
            if ($ncrbstateid !== null && $dist_state_id === $ncrbstateid) {
                $districtid = (int) $matched_dist->id;
                $districtothervalue = null;
            } else {
                // Not mapped with ncrb_statesid given in mdl_userstatedata_district -> store as 'other'
                $districtid = 0;
                $districtothervalue = $matched_dist->name ?: $rawdist;
            }
        } else {
            $districtid = 0;
            $districtothervalue = $rawdist;
        }
    }
    if (!empty($rawdata['districtothervalue'])) {
        $districtid = 0;
        $districtothervalue = trim($rawdata['districtothervalue']);
    }

    // 5. Posting lookup
    $rawpost = trim($rawdata['posting'] ?? $rawdata['profile_field_posting'] ?? $rawdata['postingid'] ?? '');
    $postingid = null;
    $postingothervalue = null;

    $ncrbdistrictid = null;
    if ($districtid && $districtid > 0) {
        $dt = $DB->get_record('userstatedata_district', ['id' => $districtid]);
        if ($dt && isset($dt->ncrb_districtid) && $dt->ncrb_districtid !== '' && $dt->ncrb_districtid !== null) {
            $ncrbdistrictid = (int) $dt->ncrb_districtid;
        }
    }

    if ($rawpost !== '') {
        $matched_post = null;
        if (is_numeric($rawpost) && (int) $rawpost > 0) {
            $matched_post = $DB->get_record('userstatedata_posting', ['id' => (int) $rawpost]);
            if (!$matched_post) {
                $matched_post = $DB->get_record('userstatedata_posting', ['ncrb_psid' => (int) $rawpost]);
            }
        }
        if (!$matched_post) {
            if ($ncrbdistrictid !== null) {
                $matched_post = $DB->get_record_select('userstatedata_posting',
                    'LOWER(TRIM(name)) = LOWER(TRIM(:name)) AND districtid = :districtid',
                    ['name' => $rawpost, 'districtid' => $ncrbdistrictid]
                );
            } else {
                $matched_post = $DB->get_record_select('userstatedata_posting',
                    'LOWER(TRIM(name)) = LOWER(TRIM(:name))',
                    ['name' => $rawpost]
                );
            }
        }

        if ($matched_post) {
            $post_district_id = (int)$matched_post->districtid;
            if ($ncrbdistrictid !== null && $post_district_id === $ncrbdistrictid) {
                $postingid = (int) $matched_post->id;
                $postingothervalue = null;
            } else {
                // Not mapped with ncrb_districtid from mdl_userstatedata_posting -> store as 'other'
                $postingid = 0;
                $postingothervalue = $matched_post->name ?: $rawpost;
            }
        } else {
            $postingid = 0;
            $postingothervalue = $rawpost;
        }
    }
    if (!empty($rawdata['postingothervalue'])) {
        $postingid = 0;
        $postingothervalue = trim($rawdata['postingothervalue']);
    }

    // 6. Department lookup
    $rawdept = trim($rawdata['department'] ?? $rawdata['profile_field_department'] ?? $rawdata['departmentid'] ?? $rawdata['deartmentid'] ?? '');
    if ($rawdept === '' && $userid > 0) {
        $coredep = $DB->get_field('user', 'department', ['id' => $userid]);
        if (!empty($coredep)) {
            $rawdept = trim($coredep);
        }
    }
    $departmentid = null;
    $departmentothervalue = null;
    if ($rawdept !== '') {
        if (is_numeric($rawdept) && (int) $rawdept > 0) {
            $dept = $DB->get_record('userstatedata_department', ['id' => (int) $rawdept]);
            if ($dept) {
                $departmentid = (int) $dept->id;
            }
        }
        if (!$departmentid) {
            $params = ['name' => $rawdept];
            $sql = 'LOWER(TRIM(name)) = LOWER(TRIM(:name))';
            if ($typeofuserid && $typeofuserid > 0) {
                $sql .= ' AND typeofuserid = :typeofuserid';
                $params['typeofuserid'] = $typeofuserid;
            }
            $dept = $DB->get_record_select('userstatedata_department', $sql, $params);
            if (!$dept && isset($params['typeofuserid'])) {
                $dept = $DB->get_record_select('userstatedata_department', 'LOWER(TRIM(name)) = LOWER(TRIM(:name))', ['name' => $rawdept]);
            }
            if ($dept) {
                $departmentid = (int) $dept->id;
            } else {
                $departmentid = 0;
                $departmentothervalue = $rawdept;
            }
        }
    }
    if (!empty($rawdata['departmentothervalue']) || !empty($rawdata['departementothervalue'])) {
        $departmentid = 0;
        $departmentothervalue = trim($rawdata['departmentothervalue'] ?? $rawdata['departementothervalue']);
    }

    $savedata = [
        'typeofuserid' => $typeofuserid,
        'typeofuserothervalue' => $typeofuserothervalue,
        'designationid' => $designationid,
        'designationothervalue' => $designationothervalue,
        'statesid' => $statesid,
        'statesothervalue' => $statesothervalue,
        'districtid' => $districtid,
        'districtothervalue' => $districtothervalue,
        'postingid' => $postingid,
        'postingothervalue' => $postingothervalue,
        'departmentid' => $departmentid,
        'departmentothervalue' => $departmentothervalue,
        'idtype' => trim($rawdata['idtype'] ?? $rawdata['profile_field_idtype'] ?? ''),
        'idnumber' => trim($rawdata['idnumber'] ?? $rawdata['profile_field_idnumber'] ?? ''),
        'mobile' => trim($rawdata['mobile'] ?? $rawdata['phone1'] ?? $rawdata['profile_field_mobile'] ?? ''),
    ];

    return local_userstatedata_save_user_state_data($userid, $savedata);
}

/**
 * Get the saved state data for a given Moodle user.
 *
 * @param int $userid
 * @return stdClass|false
 */
function local_userstatedata_get_user_state_data(int $userid)
{
    global $DB;
    $record = $DB->get_record('userstatedata_complete_data', ['userid' => $userid]);
    if ($record) {
        $val = $record->departmentid ?? $record->departementid ?? $record->deartmentid ?? null;
        $otherval = $record->departmentothervalue ?? $record->departementothervalue ?? null;
        $record->departmentid = $val;
        $record->departementid = $val;
        $record->deartmentid = $val;
        $record->departmentothervalue = $otherval;
        $record->departementothervalue = $otherval;
    }
    return $record;
}

/**
 * Extend the Moodle signup form with user state data dropdowns and conditional text fields.
 *
 * @param moodleform $mform
 */
function local_userstatedata_extend_signup_form($mform)
{
    local_userstatedata_extend_user_edit_form($mform, null);
}

/**
 * Extend user edit form (user/editadvanced.php and user/edit.php) with user state data fields.
 * Autopopulates saved values from database if editing an existing user profile.
 *
 * @param moodleform $mform
 * @param stdClass|null $user User object being edited
 */
function local_userstatedata_extend_user_edit_form($mform, $user = null)
{
    global $CFG, $DB;

    $userid = ($user && !empty($user->id) && (int) $user->id > 0) ? (int) $user->id : 0;
    $saved = $userid ? local_userstatedata_get_user_state_data($userid) : false;

    // Submitted values for re-populating dropdowns on form reload/validation failure
    $submitted_typeofuserid = optional_param('typeofuserid', 0, PARAM_INT);
    $submitted_statesid = optional_param('statesid', '', PARAM_RAW);
    $submitted_districtid = optional_param('districtid', '', PARAM_RAW);

    // Active typeofuserid
    $active_typeofuserid = $submitted_typeofuserid;
    if (!$active_typeofuserid && $saved && !empty($saved->typeofuserid)) {
        $active_typeofuserid = (int) $saved->typeofuserid;
    }

    // Active statesid
    $active_statesid = $submitted_statesid;
    if ($active_statesid === '' && $saved) {
        if ($saved->statesid === 0 || $saved->statesid === '0') {
            $active_statesid = !empty($saved->statesothervalue) ? 'other' : '';
        } else if (!empty($saved->statesid)) {
            $active_statesid = (string) $saved->statesid;
        }
    }

    // Active districtid
    $active_districtid = $submitted_districtid;
    if ($active_districtid === '' && $saved) {
        if ($saved->districtid === 0 || $saved->districtid === '0') {
            $active_districtid = !empty($saved->districtothervalue) ? 'other' : '';
        } else if (!empty($saved->districtid)) {
            $active_districtid = (string) $saved->districtid;
        }
    }

    $types = local_userstatedata_get_types_of_user();
    $typeofuser_options = ['' => get_string('selecttypeofuser', 'local_userstatedata')];
    foreach ($types as $t) {
        $typeofuser_options[$t->id] = $t->type;
    }

    $mform->addElement('header', 'userstatedata_header', get_string('userstatedataheader', 'local_userstatedata'));

    // Mobile Number (required, 10 digits starting with 6, 7, 8, 9)
    $mform->addElement('text', 'mobile', get_string('mobile', 'local_userstatedata'), 'maxlength="10" size="20"');
    $mform->setType('mobile', PARAM_RAW);
    $mform->addRule('mobile', get_string('missingmobile', 'local_userstatedata'), 'required', null, 'client');
    $mform->addRule('mobile', get_string('invalidmobile', 'local_userstatedata'), 'regex', '/^[6789]\d{9}$/', 'client');

    if ($saved && !empty($saved->mobile)) {
        $mform->setDefault('mobile', $saved->mobile);
    } else if ($user && !empty($user->phone1)) {
        $mform->setDefault('mobile', $user->phone1);
    }

    // Select ID Type
    $idtype_options = [
        '' => get_string('selectidtype', 'local_userstatedata'),
        'police' => get_string('idtype_police', 'local_userstatedata'),
        'govt_id' => get_string('idtype_govtid', 'local_userstatedata'),
    ];
    $mform->addElement('select', 'idtype', get_string('idtype', 'local_userstatedata'), $idtype_options);
    $mform->addRule('idtype', get_string('missingidtype', 'local_userstatedata'), 'required', null, 'client');

    if ($saved && !empty($saved->idtype)) {
        $mform->setDefault('idtype', $saved->idtype);
    }

    // ID Number Value (text box shown when ID Type is selected)
    $mform->addElement('text', 'idnumber', get_string('idnumber', 'local_userstatedata'), 'size="30"');
    $mform->setType('idnumber', PARAM_RAW);

    if ($saved && !empty($saved->idnumber)) {
        $mform->setDefault('idnumber', $saved->idnumber);
    } else if ($user && !empty($user->idnumber)) {
        $mform->setDefault('idnumber', $user->idnumber);
    }

    // 1. Type of User
    $mform->addElement('select', 'typeofuserid', get_string('typeofuser', 'local_userstatedata'), $typeofuser_options);
    $mform->addRule('typeofuserid', get_string('missingtypeofuser', 'local_userstatedata'), 'required', null, 'client');


    if ($saved && !empty($saved->typeofuserid)) {
        $mform->setDefault('typeofuserid', $saved->typeofuserid);
    }

    // 2. Department (shown & required when option exists in DB for selected type of user)
    $department_options = [
        '' => get_string('selectdepartment', 'local_userstatedata'),
    ];
    if ($active_typeofuserid) {
        $depts = local_userstatedata_get_departments($active_typeofuserid);
        foreach ($depts as $dep) {
            $department_options[$dep->id] = $dep->name;
        }
    }
    $department_options['other'] = get_string('other', 'local_userstatedata');
    $mform->addElement('select', 'departmentid', get_string('department', 'local_userstatedata'), $department_options);

    $dept_default = null;
    $dept_other_default = null;
    $saveddeptid = $saved ? ($saved->departmentid ?? $saved->departementid ?? $saved->deartmentid ?? null) : null;
    $saveddeptother = $saved ? ($saved->departmentothervalue ?? $saved->departementothervalue ?? null) : null;

    if ($saveddeptid !== null) {
        if (($saveddeptid === 0 || $saveddeptid === '0') && $saveddeptother !== null) {
            $dept_default = 'other';
            $dept_other_default = $saveddeptother;
        } else if (!empty($saveddeptid)) {
            $dept_default = $saveddeptid;
        }
    }

    if ($user && !empty($user->department)) {
        $coredep = trim($user->department);
        $deptobj = null;
        if ($active_typeofuserid) {
            $deptobj = $DB->get_record_select('userstatedata_department', 'LOWER(TRIM(name)) = LOWER(TRIM(:name)) AND typeofuserid = :touid', ['name' => $coredep, 'touid' => $active_typeofuserid]);
        }
        if (!$deptobj) {
            $deptobj = $DB->get_record_select('userstatedata_department', 'LOWER(TRIM(name)) = LOWER(TRIM(:name))', ['name' => $coredep]);
        }
        if ($deptobj) {
            if ($dept_default === null || ($dept_default !== 'other' && (int)$dept_default !== (int)$deptobj->id)) {
                $dept_default = $deptobj->id;
            }
        } else if ($dept_default === null) {
            $dept_default = 'other';
            $dept_other_default = $coredep;
        }
    }

    if ($dept_default !== null) {
        $mform->setDefault('departmentid', $dept_default);
    }

    // Department Other text box
    $mform->addElement('text', 'departmentothervalue', get_string('departmentother', 'local_userstatedata'), 'size="30"');
    $mform->setType('departmentothervalue', PARAM_TEXT);
    if ($saved) {
        $saveddeptother = $saved->departmentothervalue ?? $saved->departementothervalue ?? null;
        if ($saveddeptother !== null) {
            $mform->setDefault('departmentothervalue', $saveddeptother);
        }
    } else if ($dept_other_default !== null) {
        $mform->setDefault('departmentothervalue', $dept_other_default);
    }

    // 3. Designation
    $designation_options = [
        '' => get_string('selectdesignation', 'local_userstatedata'),
    ];
    if ($active_typeofuserid) {
        $designations = local_userstatedata_get_designations($active_typeofuserid);
        foreach ($designations as $d) {
            $designation_options[$d->id] = $d->name;
        }
    }
    $designation_options['other'] = get_string('other', 'local_userstatedata');
    $mform->addElement('select', 'designationid', get_string('designation', 'local_userstatedata'), $designation_options);
    $mform->addRule('designationid', get_string('missingdesignation', 'local_userstatedata'), 'required', null, 'client');

    $desig_default = null;
    if ($saved) {
        if (($saved->designationid === 0 || $saved->designationid === '0') && $saved->designationothervalue !== null) {
            $desig_default = 'other';
        } else if (!empty($saved->designationid)) {
            $desig_default = $saved->designationid;
        }
    }
    if ($desig_default !== null) {
        $mform->setDefault('designationid', $desig_default);
    }

    // Designation Other text box
    $mform->addElement('text', 'designationothervalue', get_string('designationother', 'local_userstatedata'), 'size="30"');
    $mform->setType('designationothervalue', PARAM_TEXT);
    if ($saved && $saved->designationothervalue !== null) {
        $mform->setDefault('designationothervalue', $saved->designationothervalue);
    }

    // 4. State / UT
    $state_options = [
        '' => get_string('selectstate', 'local_userstatedata'),
    ];
    if ($active_typeofuserid) {
        $states = local_userstatedata_get_states($active_typeofuserid);
        foreach ($states as $s) {
            $state_options[$s->id] = $s->name;
        }
    }
    $state_options['other'] = get_string('other', 'local_userstatedata');
    $mform->addElement('select', 'statesid', get_string('state', 'local_userstatedata'), $state_options);
    $mform->addRule('statesid', get_string('missingstate', 'local_userstatedata'), 'required', null, 'client');

    $state_default = null;
    if ($saved) {
        if (($saved->statesid === 0 || $saved->statesid === '0') && $saved->statesothervalue !== null) {
            $state_default = 'other';
        } else if (!empty($saved->statesid)) {
            $state_default = $saved->statesid;
        }
    }
    if ($state_default !== null) {
        $mform->setDefault('statesid', $state_default);
    }

    // State Other text box
    $mform->addElement('text', 'statesothervalue', get_string('stateother', 'local_userstatedata'), 'size="30"');
    $mform->setType('statesothervalue', PARAM_TEXT);
    if ($saved && $saved->statesothervalue !== null) {
        $mform->setDefault('statesothervalue', $saved->statesothervalue);
    }

    // 5. District
    $district_options = [
        '' => get_string('selectdistrict', 'local_userstatedata'),
    ];
    if ($active_statesid && $active_statesid !== 'other' && (int) $active_statesid > 0) {
        $districts = local_userstatedata_get_districts((int) $active_statesid);
        foreach ($districts as $d) {
            $district_options[$d->id] = $d->name;
        }
    }
    $district_options['other'] = get_string('other', 'local_userstatedata');
    $mform->addElement('select', 'districtid', get_string('district', 'local_userstatedata'), $district_options);
    $mform->addRule('districtid', get_string('missingdistrict', 'local_userstatedata'), 'required', null, 'client');

    $dist_default = null;
    if ($saved) {
        if (($saved->districtid === 0 || $saved->districtid === '0') && $saved->districtothervalue !== null) {
            $dist_default = 'other';
        } else if (!empty($saved->districtid)) {
            $dist_default = $saved->districtid;
        }
    }
    if ($dist_default !== null) {
        $mform->setDefault('districtid', $dist_default);
    }

    // District Other text box
    $mform->addElement('text', 'districtothervalue', get_string('districtother', 'local_userstatedata'), 'size="30"');
    $mform->setType('districtothervalue', PARAM_TEXT);
    if ($saved && $saved->districtothervalue !== null) {
        $mform->setDefault('districtothervalue', $saved->districtothervalue);
    }

    // 6. Present Posting
    $posting_options = [
        '' => get_string('selectposting', 'local_userstatedata'),
    ];
    if ($active_districtid && $active_districtid !== 'other' && (int) $active_districtid > 0) {
        $postings = local_userstatedata_get_postings((int) $active_districtid);
        foreach ($postings as $p) {
            $posting_options[$p->id] = $p->name;
        }
    }
    $posting_options['other'] = get_string('other', 'local_userstatedata');
    $mform->addElement('select', 'postingid', get_string('posting', 'local_userstatedata'), $posting_options);
    $mform->addRule('postingid', get_string('missingposting', 'local_userstatedata'), 'required', null, 'client');

    $post_default = null;
    if ($saved) {
        if (($saved->postingid === 0 || $saved->postingid === '0') && $saved->postingothervalue !== null) {
            $post_default = 'other';
        } else if (!empty($saved->postingid)) {
            $post_default = $saved->postingid;
        }
    }
    if ($post_default !== null) {
        $mform->setDefault('postingid', $post_default);
    }

    // Present Posting Other text box
    $mform->addElement('text', 'postingothervalue', get_string('postingother', 'local_userstatedata'), 'size="30"');
    $mform->setType('postingothervalue', PARAM_TEXT);
    if ($saved && $saved->postingothervalue !== null) {
        $mform->setDefault('postingothervalue', $saved->postingothervalue);
    }

    // Inject client-side JavaScript for cascading dropdowns and toggling 'other' text inputs
    $ajaxurl = $CFG->wwwroot . '/local/userstatedata/ajax.php';
    $otherstr = get_string('other', 'local_userstatedata');
    $selectdesigstr = get_string('selectdesignation', 'local_userstatedata');
    $selectstatestr = get_string('selectstate', 'local_userstatedata');
    $selectdiststr = get_string('selectdistrict', 'local_userstatedata');
    $selectpoststr = get_string('selectposting', 'local_userstatedata');
    $selectdeptstr = get_string('selectdepartment', 'local_userstatedata');

    $script = "
<script>
document.addEventListener('DOMContentLoaded', function() {
    var typeofuserSelect = document.getElementById('id_typeofuserid');
    var designationSelect = document.getElementById('id_designationid');
    var designationOtherInput = document.getElementById('id_designationothervalue');
    var stateSelect = document.getElementById('id_statesid');
    var stateOtherInput = document.getElementById('id_statesothervalue');
    var districtSelect = document.getElementById('id_districtid');
    var districtOtherInput = document.getElementById('id_districtothervalue');
    var postingSelect = document.getElementById('id_postingid');
    var postingOtherInput = document.getElementById('id_postingothervalue');
    var departmentSelect = document.getElementById('id_departmentid');
    var departmentOtherInput = document.getElementById('id_departmentothervalue');

    function getFormRow(element) {
        if (!element) return null;
        return element.closest('.form-group, .fitem, .fcontainer, div[id^=\"fitem_\"]');
    }

    var desigRow = getFormRow(designationOtherInput);
    var stateRow = getFormRow(stateOtherInput);
    var distRow = getFormRow(districtOtherInput);
    var postRow = getFormRow(postingOtherInput);
    var deptRow = getFormRow(departmentOtherInput);
    var deptSelectRow = getFormRow(departmentSelect);

    function toggleOtherField(selectEl, rowEl, inputEl) {
        if (!selectEl || !rowEl) return;
        var val = selectEl.value;
        if (val === 'other' || val === '0') {
            rowEl.style.display = '';
        } else {
            rowEl.style.display = 'none';
        }
    }

    function checkDepartmentVisibility() {
        if (!departmentSelect || !deptSelectRow) return;
        var typeVal = typeofuserSelect ? typeofuserSelect.value : '';
        if (!typeVal) {
            deptSelectRow.style.display = 'none';
            departmentSelect.disabled = true;
            departmentSelect.value = '';
            departmentSelect.removeAttribute('required');
            departmentSelect.removeAttribute('aria-required');
            if (deptRow) deptRow.style.display = 'none';
            return;
        }
        // If department dropdown options already exist (more than default + other or non-empty value), show row
        var hasRealOptions = false;
        for (var i = 0; i < departmentSelect.options.length; i++) {
            var optVal = departmentSelect.options[i].value;
            if (optVal !== '' && optVal !== 'other' && optVal !== '0') {
                hasRealOptions = true;
                break;
            }
        }
        if (hasRealOptions) {
            deptSelectRow.style.display = '';
            departmentSelect.disabled = false;
            departmentSelect.setAttribute('required', 'required');
            toggleOtherField(departmentSelect, deptRow, departmentOtherInput);
        } else {
            // Check via AJAX
            fetch('" . $ajaxurl . "?action=get_departments&typeofuserid=' + typeVal)
                .then(function(res) { return res.json(); })
                .then(function(data) {
                    if (Array.isArray(data) && data.length > 0) {
                        deptSelectRow.style.display = '';
                        departmentSelect.disabled = false;
                        departmentSelect.setAttribute('required', 'required');
                        toggleOtherField(departmentSelect, deptRow, departmentOtherInput);
                    } else {
                        deptSelectRow.style.display = 'none';
                        departmentSelect.disabled = true;
                        departmentSelect.value = '';
                        departmentSelect.removeAttribute('required');
                        departmentSelect.removeAttribute('aria-required');
                        if (deptRow) deptRow.style.display = 'none';
                    }
                });
        }
    }

    var idtypeSelect = document.getElementById('id_idtype');
    var idnumberInput = document.getElementById('id_idnumber');
    var idnumberRow = getFormRow(idnumberInput);
    var mobileInput = document.getElementById('id_mobile');

    if (mobileInput) {
        mobileInput.addEventListener('input', function() {
            this.value = this.value.replace(/[^0-9]/g, '').slice(0, 10);
        });
    }

    function checkIdNumberVisibility() {
        if (!idtypeSelect || !idnumberRow) return;
        var val = idtypeSelect.value;
        if (val && val !== '') {
            idnumberRow.style.display = '';
            if (idnumberInput) {
                idnumberInput.disabled = false;
                idnumberInput.setAttribute('required', 'required');
            }
        } else {
            idnumberRow.style.display = 'none';
            if (idnumberInput) {
                idnumberInput.disabled = true;
                idnumberInput.value = '';
                idnumberInput.removeAttribute('required');
                idnumberInput.removeAttribute('aria-required');
            }
        }
    }

    if (idtypeSelect) {
        idtypeSelect.addEventListener('change', function() {
            checkIdNumberVisibility();
        });
    }

    function checkAllOtherFields() {
        toggleOtherField(designationSelect, desigRow, designationOtherInput);
        toggleOtherField(stateSelect, stateRow, stateOtherInput);
        toggleOtherField(districtSelect, distRow, districtOtherInput);
        toggleOtherField(postingSelect, postRow, postingOtherInput);
        toggleOtherField(departmentSelect, deptRow, departmentOtherInput);
        checkDepartmentVisibility();
        checkIdNumberVisibility();
    }

    checkAllOtherFields();

    if (designationSelect) {
        designationSelect.addEventListener('change', function() {
            toggleOtherField(designationSelect, desigRow, designationOtherInput);
            if (designationSelect.value !== 'other' && designationSelect.value !== '0' && designationOtherInput) {
                designationOtherInput.value = '';
            }
        });
    }

    if (departmentSelect) {
        departmentSelect.addEventListener('change', function() {
            toggleOtherField(departmentSelect, deptRow, departmentOtherInput);
            if (departmentSelect.value !== 'other' && departmentSelect.value !== '0' && departmentOtherInput) {
                departmentOtherInput.value = '';
            }
        });
    }

    if (districtSelect) {
        districtSelect.addEventListener('change', function() {
            toggleOtherField(districtSelect, distRow, districtOtherInput);
            if (districtSelect.value !== 'other' && districtSelect.value !== '0' && districtOtherInput) {
                districtOtherInput.value = '';
            }
            var distVal = districtSelect.value;
            if (distVal === 'other' || distVal === '0' || !distVal) {
                postingSelect.innerHTML = '<option value=\"\">" . addslashes($selectpoststr) . "</option><option value=\"other\">" . addslashes($otherstr) . "</option>';
                toggleOtherField(postingSelect, postRow, postingOtherInput);
            } else {
                fetch('" . $ajaxurl . "?action=get_postings&districtid=' + distVal)
                    .then(function(res) { return res.json(); })
                    .then(function(data) {
                        var currentPostingVal = postingSelect.value;
                        var html = '<option value=\"\">" . addslashes($selectpoststr) . "</option>';
                        if (Array.isArray(data)) {
                            data.forEach(function(p) {
                                html += '<option value=\"' + p.id + '\">' + p.name + '</option>';
                            });
                        }
                        html += '<option value=\"other\">" . addslashes($otherstr) . "</option>';
                        postingSelect.innerHTML = html;
                        if (currentPostingVal) {
                            postingSelect.value = currentPostingVal;
                        }
                        toggleOtherField(postingSelect, postRow, postingOtherInput);
                    });
            }
        });
    }

    if (postingSelect) {
        postingSelect.addEventListener('change', function() {
            toggleOtherField(postingSelect, postRow, postingOtherInput);
            if (postingSelect.value !== 'other' && postingSelect.value !== '0' && postingOtherInput) {
                postingOtherInput.value = '';
            }
        });
    }

    if (stateSelect) {
        stateSelect.addEventListener('change', function() {
            toggleOtherField(stateSelect, stateRow, stateOtherInput);
            if (stateSelect.value !== 'other' && stateSelect.value !== '0' && stateOtherInput) {
                stateOtherInput.value = '';
            }
            var stateVal = stateSelect.value;
            districtSelect.innerHTML = '<option value=\"\">" . addslashes($selectdiststr) . "</option><option value=\"other\">" . addslashes($otherstr) . "</option>';
            postingSelect.innerHTML = '<option value=\"\">" . addslashes($selectpoststr) . "</option><option value=\"other\">" . addslashes($otherstr) . "</option>';
            toggleOtherField(districtSelect, distRow, districtOtherInput);
            toggleOtherField(postingSelect, postRow, postingOtherInput);

            if (stateVal && stateVal !== 'other' && stateVal !== '0') {
                fetch('" . $ajaxurl . "?action=get_districts&statesid=' + stateVal)
                    .then(function(res) { return res.json(); })
                    .then(function(data) {
                        var html = '<option value=\"\">" . addslashes($selectdiststr) . "</option>';
                        if (Array.isArray(data)) {
                            data.forEach(function(d) {
                                html += '<option value=\"' + d.id + '\">' + d.name + '</option>';
                            });
                        }
                        html += '<option value=\"other\">" . addslashes($otherstr) . "</option>';
                        districtSelect.innerHTML = html;
                    });
            }
        });
    }

    if (typeofuserSelect) {
        typeofuserSelect.addEventListener('change', function() {
            var typeVal = typeofuserSelect.value;
            designationSelect.innerHTML = '<option value=\"\">" . addslashes($selectdesigstr) . "</option><option value=\"other\">" . addslashes($otherstr) . "</option>';
            stateSelect.innerHTML = '<option value=\"\">" . addslashes($selectstatestr) . "</option><option value=\"other\">" . addslashes($otherstr) . "</option>';
            districtSelect.innerHTML = '<option value=\"\">" . addslashes($selectdiststr) . "</option><option value=\"other\">" . addslashes($otherstr) . "</option>';
            postingSelect.innerHTML = '<option value=\"\">" . addslashes($selectpoststr) . "</option><option value=\"other\">" . addslashes($otherstr) . "</option>';
            if (departmentSelect) {
                departmentSelect.innerHTML = '<option value=\"\">" . addslashes($selectdeptstr) . "</option><option value=\"other\">" . addslashes($otherstr) . "</option>';
            }
            checkAllOtherFields();

            if (typeVal) {
                fetch('" . $ajaxurl . "?action=get_designations&typeofuserid=' + typeVal)
                    .then(function(res) { return res.json(); })
                    .then(function(data) {
                        var html = '<option value=\"\">" . addslashes($selectdesigstr) . "</option>';
                        if (Array.isArray(data)) {
                            data.forEach(function(d) {
                                html += '<option value=\"' + d.id + '\">' + d.name + '</option>';
                            });
                        }
                        html += '<option value=\"other\">" . addslashes($otherstr) . "</option>';
                        designationSelect.innerHTML = html;
                    });

                fetch('" . $ajaxurl . "?action=get_states&typeofuserid=' + typeVal)
                    .then(function(res) { return res.json(); })
                    .then(function(data) {
                        var html = '<option value=\"\">" . addslashes($selectstatestr) . "</option>';
                        if (Array.isArray(data)) {
                            data.forEach(function(s) {
                                html += '<option value=\"' + s.id + '\">' + s.name + '</option>';
                            });
                        }
                        html += '<option value=\"other\">" . addslashes($otherstr) . "</option>';
                        stateSelect.innerHTML = html;
                    });

                fetch('" . $ajaxurl . "?action=get_departments&typeofuserid=' + typeVal)
                    .then(function(res) { return res.json(); })
                    .then(function(data) {
                        if (departmentSelect) {
                            var html = '<option value=\"\">" . addslashes($selectdeptstr) . "</option>';
                            if (Array.isArray(data) && data.length > 0) {
                                data.forEach(function(dep) {
                                    html += '<option value=\"' + dep.id + '\">' + dep.name + '</option>';
                                });
                                html += '<option value=\"other\">" . addslashes($otherstr) . "</option>';
                                departmentSelect.innerHTML = html;
                                if (deptSelectRow) deptSelectRow.style.display = '';
                                departmentSelect.disabled = false;
                                departmentSelect.setAttribute('required', 'required');
                                toggleOtherField(departmentSelect, deptRow, departmentOtherInput);
                            } else {
                                html += '<option value=\"other\">" . addslashes($otherstr) . "</option>';
                                departmentSelect.innerHTML = html;
                                departmentSelect.value = '';
                                if (deptSelectRow) deptSelectRow.style.display = 'none';
                                departmentSelect.disabled = true;
                                departmentSelect.removeAttribute('required');
                                departmentSelect.removeAttribute('aria-required');
                                if (deptRow) deptRow.style.display = 'none';
                            }
                        }
                    });
            }
        });
    }
});
</script>
";

    $mform->addElement('html', $script);
}

/**
 * Validate submitted signup data for local_userstatedata fields.
 *
 * @param array $data
 * @return array errors
 */
function local_userstatedata_validate_extend_signup_form(array $data): array
{
    $errors = [];

    // Mobile Number validation (starting with 6, 7, 8, 9 and exactly 10 digits)
    $mobile = trim($data['mobile'] ?? $data['phone1'] ?? '');
    if (empty($mobile)) {
        $errors['mobile'] = get_string('missingmobile', 'local_userstatedata');
    } else if (!preg_match('/^[6789]\d{9}$/', $mobile)) {
        $errors['mobile'] = get_string('invalidmobile', 'local_userstatedata');
    }

    // Select ID Type validation
    if (empty($data['idtype'])) {
        $errors['idtype'] = get_string('missingidtype', 'local_userstatedata');
    } else {
        // ID Number is required when ID Type is selected
        if (empty(trim($data['idnumber'] ?? ''))) {
            $errors['idnumber'] = get_string('missingidnumber', 'local_userstatedata');
        }
    }

    if (empty($data['typeofuserid'])) {
        $errors['typeofuserid'] = get_string('missingtypeofuser', 'local_userstatedata');
    }

    if (empty($data['designationid'])) {
        $errors['designationid'] = get_string('missingdesignation', 'local_userstatedata');
    } else if (($data['designationid'] === 'other' || $data['designationid'] == '0') && empty(trim($data['designationothervalue'] ?? ''))) {
        $errors['designationothervalue'] = get_string('missingdesignationother', 'local_userstatedata');
    }

    if (empty($data['statesid'])) {
        $errors['statesid'] = get_string('missingstate', 'local_userstatedata');
    } else if (($data['statesid'] === 'other' || $data['statesid'] == '0') && empty(trim($data['statesothervalue'] ?? ''))) {
        $errors['statesothervalue'] = get_string('missingstateother', 'local_userstatedata');
    }

    if (empty($data['districtid'])) {
        $errors['districtid'] = get_string('missingdistrict', 'local_userstatedata');
    } else if (($data['districtid'] === 'other' || $data['districtid'] == '0') && empty(trim($data['districtothervalue'] ?? ''))) {
        $errors['districtothervalue'] = get_string('missingdistrictother', 'local_userstatedata');
    }

    if (empty($data['postingid'])) {
        $errors['postingid'] = get_string('missingposting', 'local_userstatedata');
    } else if (($data['postingid'] === 'other' || $data['postingid'] == '0') && empty(trim($data['postingothervalue'] ?? ''))) {
        $errors['postingothervalue'] = get_string('missingpostingother', 'local_userstatedata');
    }

    if (!empty($data['typeofuserid']) && local_userstatedata_has_departments((int) $data['typeofuserid'])) {
        $deptid = $data['departmentid'] ?? '';
        if ($deptid === '' || $deptid === null) {
            $errors['departmentid'] = get_string('missingdepartment', 'local_userstatedata');
        } else if (($deptid === 'other' || $deptid === '0' || $deptid === 0) && empty(trim($data['departmentothervalue'] ?? $data['departementothervalue'] ?? ''))) {
            $errors['departmentothervalue'] = get_string('missingdepartmentother', 'local_userstatedata');
        }
    }

    return $errors;
}

/**
 * Validate submitted user edit profile data for local_userstatedata fields.
 *
 * @param array $data
 * @return array errors
 */
function local_userstatedata_validate_extend_user_edit_form(array $data): array
{
    $errors = [];

    // Mobile Number validation (only if filled)
    $mobile = trim($data['mobile'] ?? '');
    if ($mobile !== '' && !preg_match('/^[6789]\d{9}$/', $mobile)) {
        $errors['mobile'] = get_string('invalidmobile', 'local_userstatedata');
    }

    // ID Type / ID Number validation (if ID type is selected)
    if (!empty($data['idtype']) && empty(trim($data['idnumber'] ?? ''))) {
        $errors['idnumber'] = get_string('missingidnumber', 'local_userstatedata');
    }

    // "Other" text field validations if "other" option is selected in dropdowns
    if (isset($data['designationid']) && ($data['designationid'] === 'other' || $data['designationid'] == '0') && empty(trim($data['designationothervalue'] ?? ''))) {
        $errors['designationothervalue'] = get_string('missingdesignationother', 'local_userstatedata');
    }

    if (isset($data['statesid']) && ($data['statesid'] === 'other' || $data['statesid'] == '0') && empty(trim($data['statesothervalue'] ?? ''))) {
        $errors['statesothervalue'] = get_string('missingstateother', 'local_userstatedata');
    }

    if (isset($data['districtid']) && ($data['districtid'] === 'other' || $data['districtid'] == '0') && empty(trim($data['districtothervalue'] ?? ''))) {
        $errors['districtothervalue'] = get_string('missingdistrictother', 'local_userstatedata');
    }

    if (isset($data['postingid']) && ($data['postingid'] === 'other' || $data['postingid'] == '0') && empty(trim($data['postingothervalue'] ?? ''))) {
        $errors['postingothervalue'] = get_string('missingpostingother', 'local_userstatedata');
    }

    if (isset($data['departmentid']) && ($data['departmentid'] === 'other' || $data['departmentid'] == '0')) {
        if (empty(trim($data['departmentothervalue'] ?? $data['departementothervalue'] ?? '')) && empty(trim($data['department'] ?? ''))) {
            $errors['departmentothervalue'] = get_string('missingdepartmentother', 'local_userstatedata');
        }
    }

    return $errors;
}

/**
 * Handle post signup request to store submitted state data in session until user account is created.
 *
 * @param stdClass $user
 */
function local_userstatedata_post_signup_requests($user): void
{
    $data = (array) $user;
    $_SESSION['local_userstatedata_signup_data'] = [
        'typeofuserid' => $data['typeofuserid'] ?? null,
        'typeofuserothervalue' => $data['typeofuserothervalue'] ?? null,
        'designationid' => $data['designationid'] ?? null,
        'designationothervalue' => $data['designationothervalue'] ?? null,
        'statesid' => $data['statesid'] ?? null,
        'statesothervalue' => $data['statesothervalue'] ?? null,
        'districtid' => $data['districtid'] ?? null,
        'districtothervalue' => $data['districtothervalue'] ?? null,
        'postingid' => $data['postingid'] ?? null,
        'postingothervalue' => $data['postingothervalue'] ?? null,
        'departmentid' => $data['departmentid'] ?? $data['deartmentid'] ?? null,
        'departmentothervalue' => $data['departmentothervalue'] ?? $data['departementothervalue'] ?? null,
        'idtype' => $data['idtype'] ?? null,
        'idnumber' => $data['idnumber'] ?? null,
        'mobile' => $data['mobile'] ?? $data['phone1'] ?? null,
    ];

    // If $user->id is already present (e.g. immediate creation), save right away too
    if (!empty($user->id)) {
        local_userstatedata_save_user_state_data((int) $user->id, $_SESSION['local_userstatedata_signup_data']);
        unset($_SESSION['local_userstatedata_signup_data']);
    }
}

/**
 * Handle post user edit request to save submitted state data.
 *
 * @param stdClass|array $usernew
 */
function local_userstatedata_post_user_edit_requests($usernew): void
{
    $data = (array) $usernew;
    if (!empty($data['id']) && (int) $data['id'] > 0) {
        $userid = (int) $data['id'];
        local_userstatedata_save_user_state_data($userid, $data);
        local_userstatedata_mark_user_saved($userid);
    }
}

/**
 * Send welcome email to a newly created user with their credentials using configured email template.
 *
 * @param stdClass $user Moodle user object (containing username, firstname, lastname, email, id)
 * @param string $plainpassword Plaintext password provided during account creation
 * @return bool True if email sent successfully, false otherwise
 */
function local_userstatedata_send_welcome_email(stdClass $user, string $plainpassword): bool
{
    global $CFG;

    $enabled = get_config('local_userstatedata', 'welcome_email_enable');
    if ($enabled !== false && (int)$enabled === 0) {
        return false;
    }

    $subject = get_config('local_userstatedata', 'welcome_email_subject');
    if (empty($subject)) {
        $subject = get_string('default_welcomeemail_subject', 'local_userstatedata');
    }

    $body = get_config('local_userstatedata', 'welcome_email_body');
    if (empty($body)) {
        $body = get_string('default_welcomeemail_body', 'local_userstatedata');
    }

    $sitefullname = format_string(get_site()->fullname);
    $loginurl = (string) new moodle_url('/login/index.php');

    $replacements = [
        '%username%'     => $user->username ?? '',
        '%password%'     => $plainpassword,
        '%firstname%'    => $user->firstname ?? '',
        '%lastname%'     => $user->lastname ?? '',
        '%email%'        => $user->email ?? '',
        '%sitefullname%' => $sitefullname,
        '%loginurl%'     => $loginurl,
    ];

    $emailsubject = strtr($subject, $replacements);
    $emailbody = strtr($body, $replacements);

    $from = core_user::get_noreply_user();

    return email_to_user($user, $from, $emailsubject, $emailbody);
}

