# Visitor Photo Slideshow System

A complete PHP/MySQL visitor photo wall for XAMPP. Visitors submit their name, email and photos; admins review submissions; approved photos rotate on a TV/computer slideshow. Returning visitors are matched by email, so their previously approved photos remain part of the shared display.

## Technology
- HTML5, CSS3, JavaScript
- Core PHP 8+
- MySQL 5.7+ / MariaDB
- XAMPP (Apache + MySQL)

## Features
- Responsive visitor upload page
- Multiple photo upload (up to 10 files, 5 MB each)
- Server-side MIME and image validation
- Unique random filenames
- Email-based returning visitor recognition
- Consent log with timestamp and request metadata
- Admin login with PHP password hashing
- Admin dashboard and visitor list
- Photo approval, rejection and permanent deletion
- TV slideshow with configurable 2–30 second duration
- AJAX refresh to include newly approved photos

## Installation (XAMPP)
1. Copy the `visitor-photo-slideshow` folder into `C:\xampp\htdocs\` (Windows) or the equivalent XAMPP `htdocs` directory.
2. Start **Apache** and **MySQL** from the XAMPP Control Panel.
3. Open phpMyAdmin at `http://localhost/phpmyadmin`.
4. Import `database.sql`. It creates the `visitor_slideshow` database and all tables.
5. Open `config/database.php`. The default XAMPP values are host `localhost`, user `root`, blank password. Change these if your MySQL setup differs.
6. Ensure the `uploads` folder exists and Apache/PHP can write to it. The included `.htaccess` prevents directory listing and blocks PHP-like files in that folder.
7. In a browser, open `http://localhost/visitor-photo-slideshow/admin/setup.php`.
8. Create the first administrator using a real email and a password of at least 10 characters.
9. **Immediately delete `admin/setup.php`** after the account is created.
10. Open `http://localhost/visitor-photo-slideshow/` to test visitor uploads.
11. Open `http://localhost/visitor-photo-slideshow/admin/login.php` for administration.
12. Open `http://localhost/visitor-photo-slideshow/slideshow.php` on the TV/computer. Press F11 for browser full-screen.

## PHP upload configuration
For the demo, ensure `php.ini` allows the combined upload request. Recommended minimum:
```ini
file_uploads=On
upload_max_filesize=5M
post_max_size=60M
max_file_uploads=20
```
Restart Apache after editing `php.ini`. The application itself permits at most 10 files × 5 MB, but `post_max_size` should be higher than that to allow multipart overhead.

## Typical demonstration
1. Open the visitor page and submit a name, email, consent and 1–2 photos.
2. Explain that the upload is validated on the server and stored with `pending` status.
3. Sign in as administrator and open Photo submissions.
4. Approve one photo.
5. Open the slideshow page. The approved photo appears and rotates after the configured duration.
6. Submit another photo using the same email. Explain that the existing visitor record is reused.
7. Approve the new photo. Both the old and new approved photos are eligible for the slideshow.
8. Reject or delete a test photo and show that it no longer appears publicly.

## Database design
- `visitors`: one row per email identity.
- `photos`: one row per uploaded image, linked to a visitor with a foreign key.
- `admin`: administrator login credentials; passwords are stored as `password_hash()` output.
- `settings`: slideshow configuration such as seconds per slide.
- `consent_logs`: a record of the consent wording and time for each upload submission.

## Important implementation notes
- Prepared PDO statements are used for database operations.
- CSRF tokens protect state-changing forms.
- HTML output is escaped with `htmlspecialchars`.
- Upload extension is not trusted; PHP `finfo` checks MIME and `getimagesize` checks that the file is an image.
- User-supplied filenames are not used as storage paths.
- The public slideshow endpoint returns only approved photos and does not return visitor email addresses.
- The public display refreshes its photo list every 10 seconds.

## Known demo limitations / production hardening
- Email is the visitor identifier but is not verified. Add email OTP before using this on a public internet-facing site.
- Add rate limiting, CAPTCHA or abuse monitoring for public upload endpoints.
- Use HTTPS, backups, a retention policy and a documented privacy contact before production use.
- For high traffic, use background image processing, object storage/CDN, upload quotas and a queue. This demo uses local disk storage.
- The visitor's browser and PHP upload limits also apply; server-side limits cannot override a restrictive `php.ini`.
