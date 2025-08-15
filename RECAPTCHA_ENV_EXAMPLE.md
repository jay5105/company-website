# reCAPTCHA Environment Variables

Add these lines to your `.env` file:

```env
# reCAPTCHA v3 Configuration
RECAPTCHA_SITE_KEY=your_site_key_from_google_console
RECAPTCHA_SECRET_KEY=your_secret_key_from_google_console
```

## For Development/Testing

You can use Google's test keys for development:

```env
# Test Keys (for development only)
RECAPTCHA_SITE_KEY=6LeIxAcTAAAAAJcZVRqyHh71UMIEGNQ_MXjiZKhI
RECAPTCHA_SECRET_KEY=6LeIxAcTAAAAAGG-vFI1TnRWxMZNFuojJ4WifJWe
```

## Important Notes

1. **Never commit your real secret key** to version control
2. **Use different keys** for development and production
3. **Add your domain** to the reCAPTCHA console settings
4. **Test thoroughly** before deploying to production

## Getting Your Keys

1. Visit [Google reCAPTCHA Admin Console](https://www.google.com/recaptcha/admin)
2. Create a new site with reCAPTCHA v3
3. Add your domain(s)
4. Copy the Site Key and Secret Key
5. Add them to your `.env` file
