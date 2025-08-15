# reCAPTCHA v2 Setup Guide

This guide explains how to set up and configure reCAPTCHA v2 for the contact form in your Laravel application.

## What is reCAPTCHA v2?

reCAPTCHA v2 is Google's version of reCAPTCHA that shows a visible checkbox that users must click to verify they are human. It provides a clear visual indicator that the form is protected and requires user interaction.

## Setup Instructions

### 1. Get reCAPTCHA v2 Keys

1. Go to the [Google reCAPTCHA Admin Console](https://www.google.com/recaptcha/admin)
2. Click the "+" button to create a new site
3. Choose "reCAPTCHA v2" as the reCAPTCHA type
4. Select "I'm not a robot" Checkbox option
5. Add your domain(s) to the list of domains
6. Accept the terms of service and click "Submit"
7. Copy your **Site Key** and **Secret Key**

### 2. Configure Environment Variables

Add the following variables to your `.env` file:

```env
RECAPTCHA_SITE_KEY=your_site_key_here
RECAPTCHA_SECRET_KEY=your_secret_key_here
```

### 3. Configuration Files

The application is already configured with the following files:

#### `config/services.php`
```php
'recaptcha' => [
    'site_key' => env('RECAPTCHA_SITE_KEY'),
    'secret_key' => env('RECAPTCHA_SECRET_KEY'),
],
```

#### `app/Http/Controllers/ContactController.php`
The controller includes:
- Validation for the reCAPTCHA token
- Server-side verification of the token
- Simple success/failure checking

#### `resources/views/contact_us.blade.php`
The view includes:
- reCAPTCHA v2 script loading
- Visible checkbox widget
- JavaScript to check reCAPTCHA completion before form submission

## How It Works

### Frontend (JavaScript)
1. The reCAPTCHA checkbox is displayed on the form
2. User must click the checkbox to verify they are human
3. When form is submitted, JavaScript checks if reCAPTCHA is completed
4. If completed, the token is added to form data as `g-recaptcha-response`
5. The form is submitted via AJAX

### Backend (PHP)
1. The controller validates that the reCAPTCHA token is present
2. The token is sent to Google's verification endpoint
3. Google returns a response indicating success or failure
4. If verification fails, the submission is rejected
5. If verification succeeds, the form processing continues

## Customization

### Changing the Theme

You can change the reCAPTCHA theme in the view:

```html
<div class="g-recaptcha" 
     data-sitekey="{{ config('services.recaptcha.site_key') }}" 
     data-theme="light">
</div>
```

Available themes:
- `light` (default)
- `dark`

### Changing the Size

You can change the reCAPTCHA size:

```html
<div class="g-recaptcha" 
     data-sitekey="{{ config('services.recaptcha.site_key') }}" 
     data-size="normal">
</div>
```

Available sizes:
- `normal` (default)
- `compact`

## Testing

### Test Keys
For development, you can use Google's test keys:
- Site Key: `6LeIxAcTAAAAAJcZVRqyHh71UMIEGNQ_MXjiZKhI`
- Secret Key: `6LeIxAcTAAAAAGG-vFI1TnRWxMZNFuojJ4WifJWe`

## Troubleshooting

### Common Issues

1. **"reCAPTCHA verification failed"**
   - Check that your keys are correct
   - Verify the domain is added to your reCAPTCHA settings
   - Make sure the user clicked the checkbox

2. **"reCAPTCHA script not loading"**
   - Check your internet connection
   - Verify the site key is correct
   - Check browser console for JavaScript errors

3. **"Please complete the reCAPTCHA verification"**
   - User needs to click the checkbox before submitting
   - The checkbox must be visible and accessible

4. **Form submission fails**
   - Check the Laravel logs for detailed error messages
   - Verify the reCAPTCHA secret key is correct
   - Check that the verification endpoint is accessible

### Debug Mode

To enable debug mode, add this to your `.env` file:
```env
RECAPTCHA_DEBUG=true
```

Then modify the controller to log the reCAPTCHA response:
```php
if (config('app.debug')) {
    \Log::info('reCAPTCHA Response:', $recaptchaData);
}
```

## Security Considerations

1. **Never expose your secret key** in client-side code
2. **Always verify tokens server-side**
3. **Use HTTPS** in production
4. **Monitor your reCAPTCHA analytics** in the Google Admin Console

## Performance

reCAPTCHA v2 adds a visible element to your form:
- The checkbox is clearly visible to users
- Users must interact with it before submitting
- Provides clear feedback about form protection

## Analytics

You can monitor reCAPTCHA performance in the Google Admin Console:
- Success/failure rates
- Domain-specific metrics
- Bot detection effectiveness

## Support

For issues with reCAPTCHA itself, visit the [Google reCAPTCHA Help Center](https://support.google.com/recaptcha/).

For issues with this implementation, check the Laravel logs and ensure all configuration steps have been followed correctly.
