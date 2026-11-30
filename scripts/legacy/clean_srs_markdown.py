import re

def clean_srs_markdown(filepath='docs/SRS/SRS.md'):
    with open(filepath, 'r', encoding='utf-8') as f:
        content = f.read()

    # Replacements dictionary: (regex_pattern, replacement)
    replacements = [
        # Database code terms in Section 3.2
        (r'`room_tenants\.status`', 'tenant status'),
        (r'`room_tenants`', 'room tenancy records'),
        (r'`concluded_at`', 'conclusion timestamp'),
        (r'`monthly_rent_records\.status`', 'billing cycle status'),
        (r'`monthly_rent_records`', 'monthly rent records'),
        (r'`property_rooms`', 'room inventory records'),
        (r'`is_private = false`', 'shared room mode'),
        (r'`is_private = true`', 'private room mode'),
        (r'`is_private`', 'private room flag'),
        (r'`share_count = 1`', 'one occupant share'),
        (r'`share_count = capacity`', 'full room capacity'),
        (r'`user_id`', 'student account'),
        (r'`archived_at`', 'archival timestamp'),
        (r'`Property::archive\(\)`', 'archive action'),
        (r'`Property::restore\(\)`', 'restore action'),
        (r'`scopeDiscoverable`', 'directory discovery'),
        (r'`RoomManagementController::storeRoom`', 'room creation handler'),
        (r'`room_count`', 'room count'),
        (r'`PropertyController::adminLandlords`', 'landlord directory view'),
        (r'`PropertyController::adminSuspendLandlord`', 'landlord suspension handler'),
        (r'`PropertyController::adminReinstateLandlord`', 'landlord reinstatement handler'),
        (r'`users\.status`', 'account status'),
        (r'`users`', 'user accounts'),
        (r'`suspended_at`', 'suspension timestamp'),
        (r'`suspension_reason`', 'suspension reason'),
        (r'`landlord_audit_logs`', 'audit logs'),
        (r'`in:6,12`', '6 or 12 months'),
        (r'`term_months`', 'lease duration'),
        (r'`start_date`', 'start date'),
        (r'`end_date`', 'end date'),
        (r'`verified_at = now\(\)`', 'current verification timestamp'),
        (r'`verified_at`', 'verification timestamp'),
        (r'`landlord_notes`', 'landlord notes'),
        (r'`payment_verified`', 'payment verification notification'),
        (r'`payment_rejected`', 'payment rejection notification'),
        (r'`receipt_slip`', 'receipt slip'),
        (r'`RentLedgerController::markAsPaid`', 'payment verification handler'),
        (r'`RentLedgerController::rejectSlip`', 'payment rejection handler'),
        (r'`RentLedgerController::manualMarkAsPaid`', 'manual payment handler'),
        (r'`RentLedgerController::markAsUnpaid`', 'revert payment handler'),
        (r"`payment_method = 'Direct Bank Transfer / Cash'`", "payment method to Direct Bank Transfer / Cash"),
        (r'`read_at = now\(\)`', 'current read timestamp'),
        (r'`read_at`', 'read timestamp'),
        (r'`notifications`', 'notification records'),
        (r'`notification-bell\.blade\.php`', 'notification interface'),
        (r'`markAllRead`', 'mark all read action'),
        (r'`NotificationController::markAsRead`', 'notification read handler'),
        (r'`NotificationController::preferences`', 'preference settings handler'),
        (r'`updatePreferences`', 'preference update action'),
        (r'`wantsEmailFor\(\)`', 'email delivery preferences'),
        (r'`email_verification_codes`', 'verification code storage'),
        (r'`LandlordVerificationOtpNotification`', 'landlord verification notification service'),
        (r"`status = 'active'`", "status is Active"),
        (r"`status = 'suspended'`", "status is Suspended"),
        (r"`role = 'landlord'`", "role is Landlord"),
        (r"`concluded`", "Concluded"),
        (r"`pending`", "Pending"),
        (r"`paid`", "Paid"),
        (r"`unpaid`", "Unpaid"),
        (r"`active`", "Active"),
        (r"`suspended`", "Suspended"),
        (r"`null`", "cleared"),
    ]

    for pattern, repl in replacements:
        content = re.sub(pattern, repl, content)

    # Specific fix for UC001 flow steps:
    # Actor 1..5 and System 1.1..5.3
    old_uc001_actor = r'1\. Navigates to the Registration page\.<br>2\. Selects the Landlord registration channel\.<br>3\. Enters Full Name, Email, Phone Number, Password, and Password Confirmation\.<br>4\. Submits the registration form\.<br>5\. Checks email inbox and retrieves the 6-digit OTP code\.<br>6\. Enters the 6-digit OTP code into the verification form and submits\.'
    new_uc001_actor = '1. Navigates to the Registration page.<br>2. Selects the Landlord registration channel.<br>3. Enters Full Name, Email, Phone Number, Password, and Password Confirmation.<br>4. Submits the registration form.<br>5. Enters the 6-digit OTP code received in email into verification form and submits.'
    content = re.sub(old_uc001_actor, new_uc001_actor, content)

    # Specific fix for UC002 flow steps:
    old_uc002_actor = r'1\. Clicks the user profile icon or avatar in the navigation bar\.<br>2\. Selects \'View Profile\'\.<br>3\. Reviews personal details, email, contact telephone, account role, and student ID \(if applicable\)\.'
    new_uc002_actor = "1. Clicks the user profile icon or avatar in the navigation bar.<br>2. Selects 'View Profile'."
    content = re.sub(old_uc002_actor, new_uc002_actor, content)

    old_uc002_sys = r'1\.1 Retrieves account attributes \(Name, Email, Phone, Role, Avatar, and Student ID if applicable\) from the database\.<br>2\.1 Displays the Profile page showing current account attributes, avatar, and role badge\.<br>2\.2 Displays read-only institutional attributes alongside editable personal fields\.'
    new_uc002_sys = '1.1 System displays user account menu.<br>2.1 System retrieves account attributes and displays the Profile page showing personal attributes, contact details, role badge, and read-only institutional identifiers.'
    content = re.sub(old_uc002_sys, new_uc002_sys, content)

    with open(filepath, 'w', encoding='utf-8') as f:
        f.write(content)

    print("docs/SRS/SRS.md database jargon cleaned and flow steps aligned!")

if __name__ == '__main__':
    clean_srs_markdown()
