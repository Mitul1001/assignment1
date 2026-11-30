# ASSUMPTIONS.md

## Product and workflow assumptions
1. The application is a single-venue visitor photo wall, not a multi-tenant service.
2. A visitor is recognized by a unique email address. Email ownership is not verified in this classroom/demo build; production deployment should add email OTP verification to prevent impersonation.
3. A returning visitor reuses the same email. Their existing visitor record is updated with the latest display name, and their new photos are attached to that record.
4. All previously approved photos from that visitor remain eligible for the slideshow. Pending and rejected photos are never public.
5. The public slideshow rotates through all approved photos from all visitors, newest approved first.
6. The slideshow runs in a browser on a TV/computer. The operator opens `slideshow.php` and may use the browser's full-screen mode (F11). Browser kiosk mode can be configured on the display device.

## Privacy and consent assumptions
7. Photos are not shown immediately after upload. An administrator must approve each photo first.
8. The visitor must actively tick the public-display consent checkbox before submission. The application records the consent wording, timestamp, IP address and user agent.
9. Visitors confirm they have permission from people pictured. This is a basic notice, not legal advice or a substitute for venue-specific privacy review.
10. Visitors may contact the venue administrator to request removal. Admins can reject or permanently delete photos. A production service should publish a contact/privacy notice and a defined retention schedule.
11. The demo does not expose visitor email addresses on the public slideshow.

## Upload and concurrency assumptions
12. Accepted formats are JPEG, PNG and WEBP, detected using server-side MIME inspection and image decoding rather than trusting the filename.
13. Each image is limited to 5 MB; up to 10 images may be submitted in one request. PHP's `upload_max_filesize` and `post_max_size` must be configured to allow the request.
14. Filenames are generated randomly. Original filenames are retained only as metadata and are never used as disk paths.
15. Multiple visitors may submit simultaneously. MySQL InnoDB transactions protect related visitor/consent/photo inserts; a unique email constraint prevents duplicate visitor rows, and random filenames prevent collisions.
16. The host must have enough disk space and a writable `uploads/` directory. Uploads are stored on the same server in this local demo.

## Display assumptions
17. Each photo is displayed for 5 seconds by default; an administrator can select 2–30 seconds.
18. The slideshow checks for newly approved photos every 10 seconds without requiring a manual page reload. The duration setting is read when the slideshow page loads, so refresh the display after changing it.
19. The slideshow uses a simple newest-approved-first order. It does not guarantee that a visitor's photos appear consecutively.

## Scope and deployment
20. The application uses Core PHP, HTML, CSS, JavaScript, MySQL and XAMPP; no framework or third-party package is required.
21. The one-time admin setup page must be deleted after creating the first administrator.
22. This project is designed for a local assignment/demo. Before public internet deployment, add HTTPS, email verification, rate limiting, stronger operational logging, backups, privacy/retention workflows and server-level upload limits.
