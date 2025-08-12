# Contact Form Setup Guide

## Overview
The contact form has been made dynamic with email functionality. When a user submits the form, emails will be sent to both the admin and the user.

## Features
- ✅ Form validation
- ✅ AJAX submission (no page reload)
- ✅ Email to admin (notification)
- ✅ Email to user (confirmation)
- ✅ Success/Error messages
- ✅ Loading states
- ✅ Form reset after successful submission

## Email Configuration

### 1. Add to your .env file:
```env
# Admin email (where contact form submissions will be sent)
ADMIN_EMAIL=your-admin-email@example.com

# Mail configuration
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=your-email@gmail.com
MAIL_PASSWORD=your-app-password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=your-email@gmail.com
MAIL_FROM_NAME="Prince IT Solution"
```

### 2. For Gmail setup:
1. Enable 2-factor authentication on your Gmail account
2. Generate an App Password:
   - Go to Google Account settings
   - Security → 2-Step Verification → App passwords
   - Generate a new app password for "Mail"
   - Use this password in `MAIL_PASSWORD`

### 3. Alternative mail drivers:
- **For testing**: Set `MAIL_MAILER=log` - emails will be logged to `storage/logs/laravel.log`
- **For production**: Use services like Mailgun, SendGrid, or AWS SES

## Files Created/Modified

### New Files:
- `app/Http/Controllers/ContactController.php` - Handles form submission
- `app/Mail/ContactFormMail.php` - Email template class
- `resources/views/emails/contact-admin.blade.php` - Admin notification email
- `resources/views/emails/contact-user.blade.php` - User confirmation email
- `CONTACT_FORM_SETUP.md` - This setup guide

### Modified Files:
- `resources/views/contact_us.blade.php` - Added form functionality and JavaScript
- `resources/views/layouts/app.blade.php` - Added CSRF token and scripts stack
- `routes/web.php` - Added contact form routes

## Routes Added:
- `GET /contact` - Display contact form
- `POST /contact` - Handle form submission

## Testing the Form

1. Fill out the contact form on `/contact`
2. Submit the form
3. Check:
   - Success message appears
   - Form resets
   - Admin receives notification email
   - User receives confirmation email

## Troubleshooting

### Emails not sending:
1. Check your `.env` configuration
2. Verify SMTP credentials
3. Check `storage/logs/laravel.log` for errors
4. For Gmail, ensure you're using an App Password, not your regular password

### Form not submitting:
1. Check browser console for JavaScript errors
2. Verify CSRF token is present
3. Check Laravel logs for validation errors

### For development/testing:
Set `MAIL_MAILER=log` in your `.env` file to log emails instead of sending them. Check `storage/logs/laravel.log` for the email content.

## Security Features
- CSRF protection
- Form validation
- Input sanitization
- Rate limiting (can be added if needed)
- Email validation

## Customization

### Email Templates:
- Modify `resources/views/emails/contact-admin.blade.php` for admin notifications
- Modify `resources/views/emails/contact-user.blade.php` for user confirmations

### Form Fields:
- Add/remove fields in `ContactController.php` validation rules
- Update email templates to include new fields
- Modify the form in `contact_us.blade.php`

### Styling:
- Email templates use inline CSS for maximum compatibility
- Form styling uses Tailwind CSS classes


