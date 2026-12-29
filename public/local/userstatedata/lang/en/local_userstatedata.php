<?php
// This file is part of Moodle - http://moodle.org/
//
// English language strings for local_userstatedata.

defined('MOODLE_INTERNAL') || die();

$string['pluginname'] = 'User State Data';
$string['userstatedata:manage'] = 'Manage user state data reference tables';
$string['userstatedata:view'] = 'View user state data';
$string['userstatedatasettings'] = 'User State Data settings';
$string['userstatedataheader'] = 'User Details';
$string['typeofuser'] = 'Type of User';
$string['designation'] = 'Designation';
$string['designationother'] = 'Please specify Designation';
$string['state'] = 'State / UT';
$string['stateother'] = 'Please specify State / UT / Ministry';
$string['district'] = 'District/Department';
$string['districtother'] = 'Please specify District';
$string['posting'] = 'Present Posting';
$string['postingother'] = 'Please specify Present Posting';
$string['selecttypeofuser'] = 'Select Type of User...';
$string['selectdesignation'] = 'Select Designation...';
$string['selectstate'] = 'Select State / UT / Ministry...';
$string['selectdistrict'] = 'Select District...';
$string['selectposting'] = 'Select Present Posting...';
$string['other'] = 'Other';
$string['missingtypeofuser'] = 'Please select a Type of User.';
$string['missingdesignation'] = 'Please select a Designation.';
$string['missingdesignationother'] = 'Please enter your Designation.';
$string['missingstate'] = 'Please select a State / UT.';
$string['missingstateother'] = 'Please enter your State / UT.';
$string['missingdistrict'] = 'Please select a District.';
$string['missingdistrictother'] = 'Please enter your District.';
$string['missingposting'] = 'Please select a Present Posting.';
$string['missingpostingother'] = 'Please enter your Present Posting.';
$string['department'] = 'Department';
$string['departmentother'] = 'Please specify Department';
$string['selectdepartment'] = 'Select Department...';
$string['missingdepartment'] = 'Please select a Department.';
$string['missingdepartmentother'] = 'Please enter your Department.';
$string['idtype'] = 'Select ID Type';
$string['selectidtype'] = 'Select ID Type...';
$string['idtype_police'] = 'Police Employee Number';
$string['idtype_govtid'] = 'Any Govt. ID';
$string['idnumber'] = 'ID Number';
$string['missingidtype'] = 'Please select an ID Type.';
$string['missingidnumber'] = 'Please enter your ID Number.';
$string['mobile'] = 'Mobile Number';
$string['missingmobile'] = 'Please enter your Mobile Number.';
$string['invalidmobile'] = 'Mobile number must be 10 digits starting with 6, 7, 8, or 9.';
$string['userstatedataheading_desc'] = 'Manage the reference/data tables and user type settings created by this plugin.';
$string['usertypecohortheading'] = 'User Type Cohort Assignment Settings';
$string['usertypecohortheading_desc'] = 'Select the system cohort(s) for each user type. Any user added or updated with that user type (via signup form or bulk user upload) will automatically be enrolled in the selected system cohort(s).';
$string['usertypecohorts'] = 'Cohort(s) for {$a}';
$string['usertypecohorts_desc'] = 'Select system cohort(s) to automatically assign to users with user type "{$a}".';
$string['usertypegroupheading'] = 'User Type Cohort Assignment Settings';
$string['usertypegroupheading_desc'] = 'Select the system cohort(s) for each user type. Any user added or updated with that user type will automatically be added to the selected system cohort(s).';
$string['usertypegroups'] = 'Cohort(s) for {$a}';
$string['usertypegroups_desc'] = 'Select system cohort(s) to automatically assign to users with user type "{$a}".';
$string['uploadusers'] = 'Upload Users (State Data)';
$string['uploadusers_desc'] = 'Upload user accounts via CSV file and populate state data tables directly into userstatedata_complete_data.';
$string['uploadusers_help'] = 'Select a CSV file containing user details and state data. Required fields: username, email, phone1/mobile (10 digits starting with 6, 7, 8, or 9). Optional fields: firstname, lastname, password, idtype, idnumber, typeofuser, department, designation, state, district, posting, spabove (yes/no).';
$string['missingmobile_upload'] = 'Missing mobile number. Mobile number must be 10 digits starting with 6, 7, 8, or 9.';
$string['invalidmobile_upload'] = 'Invalid mobile number "{$a}". Mobile number must be 10 digits starting with 6, 7, 8, or 9.';
$string['downloadsamplecsv'] = 'Download Sample CSV Template';
$string['csvfile'] = 'CSV File';
$string['updateexisting'] = 'Update Existing Users';
$string['defaultpassword'] = 'Default Password (if omitted in CSV)';
$string['uploadresults'] = 'Upload Results';
$string['userscreated'] = 'Users Created';
$string['usersupdated'] = 'Users Updated';
$string['userserrors'] = 'Errors / Skipped';
$string['row'] = 'Row';
$string['status'] = 'Status';
$string['details'] = 'Details';
$string['welcomeemailheading'] = 'Welcome Email Settings';
$string['welcomeemailheading_desc'] = 'Configure automatic welcome email notification sent to new users when their account is created. Available placeholders: %username%, %password%, %firstname%, %lastname%, %email%, %sitefullname%, %loginurl%.';
$string['welcomeemail_enable'] = 'Enable Welcome Email';
$string['welcomeemail_enable_desc'] = 'If enabled, an email containing login credentials will be automatically sent when a new user account is created.';
$string['welcomeemail_subject'] = 'Email Subject';
$string['welcomeemail_subject_desc'] = 'Subject line of the welcome email.';
$string['welcomeemail_body'] = 'Email Body Template';
$string['welcomeemail_body_desc'] = 'Message body template for the welcome email. You can use placeholders like %username%, %password%, %firstname%, %lastname%, %email%, %sitefullname%, %loginurl%.';
$string['default_welcomeemail_subject'] = 'Your Account Details for %sitefullname%';
$string['default_welcomeemail_body'] = 'Hi %firstname%,

Your account has been created successfully.

Here are your login credentials:
Username: %username%
Password: %password%

Login URL: %loginurl%

Thank you,
%sitefullname% Admin';






$string['spabove'] = 'Are you SP and above?';
$string['selectspabove'] = '-- Select --';
$string['missingspabove'] = 'Please select whether you are SP and above.';
$string['spabove_help'] = 'Select whether the user holds the rank of SP and above (Yes or No). If specified in the CSV, the row value will take precedence.';
$string['spabovecohortheading'] = 'SP and Above Cohort Assignment Settings';
$string['spabovecohortheading_desc'] = 'Select the system cohort(s) to automatically assign to users who are marked as SP and above.';
$string['spabovecohorts'] = 'Cohort(s) for SP and Above';
$string['spabovecohorts_desc'] = 'Select system cohort(s) to automatically assign to users who have "Are you SP and above?" set to Yes (via registration, user profile, or bulk upload). Users marked as No will be removed from these cohort(s).';


