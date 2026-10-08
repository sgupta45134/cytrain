<?php
// This file is part of Moodle - http://moodle.org/
//
// Simple verification page: confirms the plugin's tables exist and shows row counts.

require(__DIR__ . '/../../config.php');
require_login();
require_capability('local/userstatedata:view', context_system::instance());

$PAGE->set_url(new moodle_url('/local/userstatedata/index.php'));
$PAGE->set_context(context_system::instance());
$PAGE->set_title(get_string('pluginname', 'local_userstatedata'));
$PAGE->set_heading(get_string('pluginname', 'local_userstatedata'));

echo $OUTPUT->header();

$tables = [
    'local_userstatedata_type_of_user'    => 'type_of_user',
    'local_userstatedata_designation'     => 'designation',
    'local_userstatedata_states'          => 'states',
    'local_userstatedata_district'        => 'district',
    'local_userstatedata_posting'         => 'posting',
    'local_userstatedata_department'      => 'department',
    'local_userstatedata_user_state_data' => 'user_state_data',
];

echo html_writer::tag('h3', 'Table status');

$table = new html_table();
$table->head = ['Logical name', 'Actual DB table (with prefix)', 'Row count'];

foreach ($tables as $dbtable => $logicalname) {
    $count = $DB->count_records($dbtable);
    $table->data[] = [$logicalname, $CFG->prefix . $dbtable, $count];
}

echo html_writer::table($table);

echo $OUTPUT->footer();
