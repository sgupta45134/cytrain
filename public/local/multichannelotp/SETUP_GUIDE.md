# Quick Setup Checklist - Multichannel OTP Plugin

## Installation Steps

- [ ] **Step 1: Place Plugin Files**
  - Extract the plugin to: `moodle/local/multichannelotp/`
  - Ensure directory structure matches the expected layout

- [ ] **Step 2: Run Database Setup**
  - Go to **Site Administration > Notifications**
  - Click "Continue" to run database upgrades
  - This creates the `local_multichannelotp` table

- [ ] **Step 3: Configure Email**
  - Ensure email is properly configured in Moodle
  - Go to **Site Administration > Server > Email**
  - Test email delivery

- [ ] **Step 4: Configure SMS (Optional but Recommended)**
  - Sign up for an SMS gateway service (e.g., Twilio, MSG91, etc.)
  - Obtain your API URL and API Key
  - Go to **Site Administration > Plugins > Local Plugins > Multichannel OTP**
  - Enter your SMS API URL and API Key

- [ ] **Step 5: Configure Plugin Settings**
  - Go to **Site Administration > Plugins > Local Plugins > Multichannel OTP**
  - Set OTP Expiry (default: 300 seconds = 5 minutes)
  - Toggle "Enable SMS OTP" (if SMS is configured)
  - Toggle "Enable Email OTP" (recommended: enabled)

- [ ] **Step 6: Test the Plugin**
  - Create a test user for verification
  - Log in with the test user
  - Verify that:
    - You receive email with OTP
    - You receive SMS (if enabled and phone number is set)
    - OTP verification page loads correctly
    - OTP is accepted and redirects to homepage

## Recommended SMS Gateways

| Provider | URL | Notes |
|----------|-----|-------|
| Twilio | https://api.twilio.com/send | Well-documented API |
| MSG91 | https://api.msg91.com/api/sendhttp.php | Popular in India |
| AWS SNS | https://sns.{region}.amazonaws.com | Enterprise solution |
| Fast2SMS | https://www.fast2sms.com/dev/bulk | Budget-friendly |
| Nexmo | https://rest.nexmo.com/sms/json | Global coverage |

## Configuration Examples

### For Twilio:
```
SMS API URL: https://api.twilio.com/Accounts/{account_sid}/Messages.json
SMS API Key: Basic {base64_encoded_credentials}
```

### For MSG91:
```
SMS API URL: https://api.msg91.com/api/sendhttp.php
SMS API Key: your_msg91_authkey
```

## User Profile Setup

**Important**: Users must have phone numbers in their Moodle profiles for SMS delivery:
- Go to **Site Administration > Users > Accounts > Browse List**
- Edit each user
- Set "Phone number 1" field
- Format: 10-digit number for India (can be without country code)

## Troubleshooting Guide

### OTP Not Sent via Email
- ✓ Check if Moodle email is configured
- ✓ Check user account has valid email address
- ✓ Check "Enable Email OTP" is toggled on in settings
- ✓ Check Moodle email logs: **Site Administration > Reports > Logs**

### OTP Not Sent via SMS
- ✓ Check user has phone number in profile
- ✓ Check SMS API URL is entered in settings
- ✓ Check SMS API Key is correct
- ✓ Check "Enable SMS OTP" is toggled on in settings
- ✓ Verify SMS gateway account has balance/credits
- ✓ Check API logs in your SMS provider's dashboard

### OTP Verification Fails
- ✓ Ensure OTP hasn't expired (5-minute default)
- ✓ Check for extra spaces or formatting in entered OTP
- ✓ Verify database connection is working
- ✓ Check Moodle debug logs for database errors

### User Gets Stuck at OTP Page
- ✓ Clear user's session: **Site Administration > Users > Sessions**
- ✓ Delete OTP entry from database manually:
  ```sql
  DELETE FROM mdl_local_multichannelotp WHERE userid = {userid};
  ```

## Security Best Practices

1. **Protect API Keys**
   - Never commit API keys to version control
   - Use environment variables if possible
   - Limit API key permissions to SMS sending only

2. **Monitor Failed Attempts**
   - Check logs regularly for failed OTP attempts
   - Investigate suspicious activity

3. **Update User Policy**
   - Inform users that OTP is time-sensitive
   - Recommend keeping phone number updated
   - Advise enabling alternative authentication methods

4. **Regular Backups**
   - Backup database regularly to preserve OTP records
   - The `local_multichannelotp` table stores OTP history

## Support & Debugging

### Enable Debug Mode (Testing Only)
```php
// In moodle/config.php, add:
@ini_set('display_errors', 1);
@ini_set('log_errors', 1);
define('DEBUG_DEVELOPER', true);
```

### View Plugin Logs
- **Site Administration > Reports > Logs**
- Filter by component: `local_multichannelotp`

### Database Verification
```sql
-- Check if table exists
SHOW TABLES LIKE 'mdl_local_multichannelotp';

-- View OTP records
SELECT userid, attempts, FROM_UNIXTIME(expiresat) as expires_at 
FROM mdl_local_multichannelotp;
```

## Performance Optimization

- Consider increasing OTP expiry time for users with slow internet
- Monitor SMS API rate limits
- Regular cleanup of expired OTP records (older than 1 day)

## Next Steps After Installation

1. [ ] Test with multiple users
2. [ ] Set up backup SMS gateway if primary fails
3. [ ] Create user documentation
4. [ ] Monitor logs for issues
5. [ ] Plan for SMS cost management

---

**Need Help?**
- Check README.md for detailed documentation
- Review CHANGES.txt for technical details
- Check Moodle logs for error messages
