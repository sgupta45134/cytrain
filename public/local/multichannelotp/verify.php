<?php
require('../../config.php');
require_once($CFG->dirroot . '/local/multichannelotp/classes/otp_manager.php');

if (!isset($SESSION->otp_pending) || $SESSION->otp_pending !== true) {
    require_login();
}

$userid = $USER->id;

$url = new moodle_url('/local/multichannelotp/verify.php');
$PAGE->set_url($url);
$PAGE->set_context(context_system::instance());
$PAGE->set_pagelayout('popup');
$PAGE->set_title(get_string('verifyotp', 'local_multichannelotp'));

// Redirect if OTP is already verified
if (!empty($SESSION->otp_verified)) {
    redirect($CFG->wwwroot);
}

$message = '';
$success = false;
$remaining_attempts = \local_multichannelotp\otp_manager::get_remaining_attempts($userid);

// Handle OTP verification POST request
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['verify_otp'])) {
    $enteredotp = required_param('otp', PARAM_TEXT);
    
    // Check remaining attempts
    if ($remaining_attempts <= 0) {
        $message = get_string('otpattemptsexceeded', 'local_multichannelotp');
    } else if (\local_multichannelotp\otp_manager::verify($userid, $enteredotp)) {
        // OTP is correct - mark as verified
        $SESSION->otp_verified = true;
        unset($SESSION->otp_pending);
        $message = get_string('otpverified', 'local_multichannelotp');
        $success = true;
        // Redirect after short delay to show success message
        redirect($CFG->wwwroot);
    } else {
        // OTP is incorrect
        $remaining_attempts = \local_multichannelotp\otp_manager::get_remaining_attempts($userid);
        if ($remaining_attempts <= 0) {
            $message = get_string('otpattemptsexceeded', 'local_multichannelotp');
        } else {
            $message = get_string('otpinvalid', 'local_multichannelotp') . 
                      ' (' . get_string('attemptsremaining', 'local_multichannelotp', $remaining_attempts) . ')';
        }
    }
}

// Don't show header for OTP entry, only show form
if (empty($success)):
    // Minimal output for OTP entry - no header/footer
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title><?php echo get_string('verifyotp', 'local_multichannelotp'); ?></title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <style>
        body {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
            background-color: #f5f5f5;
            margin: 0;
            padding: 20px;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }
        .otp-container {
            background: white;
            padding: 40px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            max-width: 400px;
            width: 100%;
        }
        h1 {
            text-align: center;
            color: #333;
            margin-top: 0;
        }
        .alert {
            padding: 12px;
            margin-bottom: 20px;
            border-radius: 4px;
        }
        .alert-info {
            background-color: #e7f3ff;
            color: #004085;
            border: 1px solid #b3d9ff;
        }
        .alert-danger {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        .alert-success {
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        .form-group {
            margin-bottom: 20px;
        }
        label {
            display: block;
            margin-bottom: 8px;
            color: #333;
            font-weight: 500;
        }
        input[type="text"], input[type="number"] {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 16px;
            box-sizing: border-box;
        }
        button {
            width: 100%;
            padding: 10px;
            background-color: #007bff;
            color: white;
            border: none;
            border-radius: 4px;
            font-size: 16px;
            cursor: pointer;
        }
        button:hover {
            background-color: #0056b3;
        }
        .links {
            margin-top: 20px;
            text-align: center;
        }
        .links a {
            color: #007bff;
            text-decoration: none;
            margin: 0 10px;
            font-size: 14px;
        }
        .links a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="otp-container">
        <h1><?php echo get_string('verifyotp', 'local_multichannelotp'); ?></h1>
        
        <?php
        // Show security notification
        echo '<div class="alert alert-info"><strong>' . get_string('securityverification', 'local_multichannelotp') . '</strong></div>';

        if (!empty($message)) {
            $class = $success ? 'alert-success' : 'alert-danger';
            echo '<div class="alert ' . $class . '">' . htmlspecialchars($message) . '</div>';
        }
        ?>
        
        <form method="POST" class="form" autocomplete="off">
            <div class="form-group">
                <label for="otp"><?php echo get_string('otp', 'local_multichannelotp'); ?></label>
                <input type="text" 
                       id="otp" 
                       name="otp" 
                       class="form-control" 
                       placeholder="<?php echo get_string('otp', 'local_multichannelotp'); ?>"
                       required 
                       maxlength="6" 
                       pattern="[0-9]{6}"
                       autocomplete="off"
                       inputmode="numeric">
            </div>
            <input type="hidden" name="verify_otp" value="1">
            <button type="submit" class="btn btn-primary"><?php echo get_string('verifyotp', 'local_multichannelotp'); ?></button>
        </form>

        <div class="links">
            <a href="<?php echo (new moodle_url('/local/multichannelotp/resend.php'))->out(); ?>">
                <?php echo get_string('resendotp', 'local_multichannelotp'); ?>
            </a>
            |
            <a href="<?php echo (new moodle_url('/local/multichannelotp/cancel.php'))->out(); ?>">
                <?php echo get_string('cancel'); ?>
            </a>
        </div>
    </div>
</body>
</html>
<?php
    else:
        // OTP verified successfully, show header/footer with success message
        echo $OUTPUT->header();
        echo '<div class="alert alert-success">' . htmlspecialchars($message) . '</div>';
        echo $OUTPUT->footer();
    endif;