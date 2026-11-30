# Testing Guide

Use a local XAMPP installation and a few harmless test images.

| Test | Steps | Expected result |
|---|---|---|
| First-time visitor | Submit a new name/email and a JPG | Visitor row created; photo is pending |
| Consent required | Submit without checking consent | Upload is rejected with a message |
| Invalid email | Enter malformed email | Form validation blocks or server rejects it |
| Returning visitor | Submit again with the same email | Same visitor record is reused; new photo is linked to it |
| Previous photos | Approve first upload, then upload another with same email | Both approved photos remain eligible for slideshow |
| Approval workflow | Approve a pending photo | It appears on slideshow within about 10 seconds |
| Rejection workflow | Reject a pending photo | It does not appear on public slideshow |
| Deletion | Delete an existing photo from admin | Database row and image file are removed |
| File type | Try a renamed non-image file | Server MIME/image validation rejects it |
| File size | Try an image larger than 5 MB | Server rejects it |
| Count limit | Select 11 images | Server rejects the submission |
| Slideshow timing | Set 2 seconds in admin settings | Slides rotate approximately every 2 seconds after refreshing slideshow |
| Concurrent submissions | Submit from two browser sessions with different emails | Separate visitor/photo records are created without filename collision |
| Admin authentication | Enter incorrect password | Login is denied |
| CSRF protection | Remove/change hidden CSRF token and submit admin action | Request is rejected |

## Manual database checks
Run these in phpMyAdmin's SQL tab:
```sql
SELECT * FROM visitors ORDER BY id DESC;
SELECT id, visitor_id, file_name, status, created_at FROM photos ORDER BY id DESC;
SELECT visitor_id, consented_at, consent_text FROM consent_logs ORDER BY id DESC;
SELECT * FROM settings;
```

## Assignment explanation prompts
Be prepared to explain:
1. Why email is used to recognize a returning visitor, and why production should verify it.
2. Why the upload is pending until admin approval.
3. Why checking only the file extension is unsafe.
4. Why random filenames and a unique database constraint help concurrent uploads.
5. Why the slideshow endpoint returns only approved photos.
6. How the AJAX polling allows a newly approved photo to appear without refreshing the TV page.
