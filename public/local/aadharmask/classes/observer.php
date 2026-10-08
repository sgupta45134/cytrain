<?php
namespace local_aadharmask;

defined('MOODLE_INTERNAL') || die();

class observer {

    public static function mask_aadhaar(\core\event\user_profile_viewed $event) {
        global $DB, $PAGE;

        $userid = $event->relateduserid;

        // Get Aadhaar custom field (change shortname if needed)
        $field = $DB->get_record('user_info_field', ['shortname' => 'EIN']);
        if (!$field) {
            return;
        }

        $data = $DB->get_record('user_info_data', [
            'userid' => $userid,
            'fieldid' => $field->id
        ]);

        if ($data && strlen($data->data) >= 4) {
            $last4 = substr($data->data, -4);
            $masked = str_repeat('*', strlen($data->data) - 4) . $last4;

            // Replace value only for display
            $PAGE->requires->js_init_code("
    document.addEventListener('DOMContentLoaded', function () {
        document.querySelectorAll('li.contentnode dl').forEach(dl => {
            const dt = dl.querySelector('dt');
            const dd = dl.querySelector('dd');

            if (!dt || !dd) return;

            if (dt.textContent.trim() === 'Aadhar No') {
                const value = dd.textContent.trim();

                if (value.length >= 4) {
                    const masked =
                        '*'.repeat(value.length - 4) + value.slice(-4);
                    dd.textContent = masked;
                }
            }
            if (dt.textContent.trim() === 'Enter ID Number') {
                const value = dd.textContent.trim();

                if (value.length >= 4) {
                    const masked =
                        '*'.repeat(value.length - 4) + value.slice(-4);
                    dd.textContent = masked;
                }
            }
        });
    });
");
        }
    }
}
