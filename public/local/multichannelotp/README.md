# Multichannel OTP Plugin for Moodle

A comprehensive Moodle local plugin that adds Two-Factor Authentication (2FA) using One-Time Passwords (OTP) via email and SMS.

## Features

- **Dual Channel OTP Delivery**: Send OTP via both email and SMS simultaneously
- **Secure OTP Storage**: OTP hashed using bcrypt algorithm
- **Time-based Expiry**: OTPs expire after a configurable time period (default 5 minutes)
- **Attempt Limiting**: Maximum 5 verification attempts before OTP expires
- **Event-based Integration**: Uses Moodle's event observer system
- **Configurable Settings**: Admin panel to configure SMS API and OTP expiry

## Requirements

- Moodle 4.0 or later (Version 2022041900+)
- PHP 7.4 or higher
- SMS Gateway API (optional, for SMS delivery)

## Installation

1. Download the plugin and extract it to: `moodle/local/multichannelotp/`
2. Go to **Site Administration > Notifications** and run the database upgrade
3. Configure the plugin settings at **Site Administration > Plugins > Local Plugins > Multichannel OTP**

## Configuration

### Required Settings

After installation, configure the following in the plugin settings:

#### 1. SMS API Configuration (Optional)
- **SMS API URL**: The endpoint of your SMS gateway service
  - Example: `https://api.smsprovider.com/send`
- **SMS API Key**: Your authentication key for the SMS gateway

#### 2. OTP Configuration
- **OTP Expiry**: Time in seconds before OTP expires (default: 300 seconds = 5 minutes)
- **Enable SMS**: Toggle SMS OTP delivery (default: enabled)
- **Enable Email**: Toggle email OTP delivery (default: enabled)

### Supported SMS Gateways

The plugin is compatible with any SMS gateway that accepts JSON POST requests. Your SMS gateway API should accept:

```json
{
  "mobile": "919876543210",
  "message": "Your Moodle OTP is: 123456",
  "apikey": "your-api-key"
}
```

Popular SMS Gateways:
- Twilio
- AWS SNS
- Nexmo/Vonage
- MSG91
- Fast2SMS
- Textlocal

## How It Works

### User Login Flow

1. User logs in successfully with username/password
2. `\core\event\user_loggedin` event is triggered
3. Plugin observer intercepts the event
4. 6-digit OTP is generated and hashed
5. OTP is sent via email and SMS (if enabled and phone number exists)
6. User is redirected to `/local/multichannelotp/verify.php`
7. User enters OTP
8. OTP is verified against stored hash
9. Session is marked as `otp_verified`
10. User is redirected to Moodle homepage

### File Structure

```
multichannelotp/
├── classes/
│   ├── otp_manager.php      # OTP generation and verification
│   ├── sms_service.php      # SMS gateway integration
│   └── observer.php         # Event observer for user login
├── db/
│   ├── access.php           # Capability definitions
│   ├── events.php           # Event observers configuration
│   └── install.xml          # Database schema
├── lang/
│   └── en/
│       └── local_multichannelotp.php  # English language strings
├── templates/
│   └── otp_form.mustache    # OTP verification form template
├── lib.php                  # Plugin hooks
├── settings.php             # Admin settings page
├── verify.php               # OTP verification page
├── resend.php               # OTP resend page
├── version.php              # Plugin version information
└── README.md               # This file
```

## Database Schema

The plugin creates a single table `local_multichannelotp`:

| Column | Type | Description |
|--------|------|-------------|
| id | INT | Primary key |
| userid | INT | Foreign key to user table |
| otp | VARCHAR(255) | Hashed OTP |
| attempts | INT | Failed verification attempts |
| expiresat | INT | Unix timestamp for expiry |
| timecreated | INT | Creation timestamp |

## API Reference

### OTP Manager Class

```php
// Generate OTP for user
$otp = \local_multichannelotp\otp_manager::generate($userid);

// Verify OTP
$verified = \local_multichannelotp\otp_manager::verify($userid, '123456');

// Get remaining attempts
$remaining = \local_multichannelotp\otp_manager::get_remaining_attempts($userid);

// Check if OTP is still valid
$valid = \local_multichannelotp\otp_manager::is_valid($userid);

// Delete OTP
\local_multichannelotp\otp_manager::delete($userid);
```

### SMS Service Class

```php
// Send SMS
$result = \local_multichannelotp\sms_service::send($mobile, $message);
```

## Security Features

- **Password Hashing**: OTP is hashed using bcrypt before storage
- **Attempt Limiting**: Maximum 5 failed attempts locks the OTP
- **Time-based Expiry**: OTP automatically expires after configured time
- **Secure Transmission**: SMS and email are sent through official Moodle methods
- **Input Validation**: All user inputs are validated and sanitized
- **Session Protection**: OTP verification status tracked in session

## Troubleshooting

### OTP Not Being Sent

1. Check if email is configured in Moodle
2. Verify SMS API URL and key are configured
3. Check if user has phone number in their profile
4. Check Moodle debug logs for errors

### OTP Verification Fails

1. Ensure OTP hasn't expired (5-minute default timeout)
2. Check for typos in entered OTP
3. Verify database table exists and is accessible
4. Check user attempt count (max 5 attempts)

### SMS Not Received

1. Verify mobile number format (10 digits for Indian numbers)
2. Check SMS API configuration
3. Verify API key is correct
4. Check API logs/dashboard for delivery status
5. Ensure SMS is enabled in plugin settings

## Development & Testing

### Testing the Plugin

1. Enable debug mode in Moodle for detailed error messages
2. Check logs at: **Site Administration > Server > Logs**
3. Monitor email delivery via: **Site Administration > Plugins > Message outputs > Email**

### Custom Implementation

To implement your own SMS gateway, modify the `send()` method in `sms_service.php`:

```php
public static function send($mobile, $message) {
    // Your custom implementation
    $success = your_api_call($mobile, $message);
    return $success;
}
```

## Capabilities

The plugin defines one capability:
- `local/multichannelotp:manage` - Allows users to manage OTP configuration (Managers only)

## Future Enhancements

- Admin panel to view/manage OTP logs
- User preferences for OTP channels
- TOTP (Time-based OTP) support
- Biometric authentication fallback
- OTP delivery status tracking
- Multiple device support

## License

This plugin is released under the GPL-3.0 License. See the COPYING.txt file for details.

## Support

For issues, feature requests, or contributions, please refer to the Moodle documentation or contact the plugin maintainer.

## Changelog

### Version 1.0.0 (2026-02-26)
- Initial release
- Email and SMS OTP delivery
- Configurable expiry and limits
- Event-based integration

---

**Note**: This plugin requires proper configuration of your Moodle installation's email settings and an SMS gateway API service.
