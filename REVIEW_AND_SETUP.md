# OTTMS — reviewed project setup

## Files changed
- `index.php`: public searchable train/route/class listing; booking requires login.
- `users/payment.php`: detects missing GD, QR output in-memory, verifies booking ownership, CSRF-protected **simulation-only** payment confirmation. No real payment gateway.
- `users/book.php`: validates date, seat count, train/class association and per-date capacity.
- `users/download_ticket.php`: requires paid booking; uses temporary QR filename and ASCII BDT for legacy FPDF.

## Install
1. Back up your original files and export `ottms_db` in phpMyAdmin.
2. Copy the **inner** `ottms/ottms/` project files into your existing web-root folder, preserving paths.
3. In XAMPP Apache Config > PHP (php.ini), enable `extension=gd`; restart Apache.
4. Confirm `test_gd.php` reports GD enabled.
5. Verify `ottms_db` has trains and `train_classes` records; the included SQL defines tables but does not seed trains.
6. Visit your actual project URL (often `http://localhost/ottms/ottms/index.php`).

## Important limitations
- Payments are simulated, not connected to bKash or any gateway. The demo QR is not a valid payment request.
- No real train inventory per class, timetable or fare validation is implemented.
- Existing SQL schema does not record seat numbers or payment transaction IDs.
- Existing `download_ticket.php` QR does not connect to an online verification endpoint.
- This review is static; run and test locally with XAMPP and your actual database.
- Avoid uploading database dumps with real personal data, credentials, or generated tickets to public GitHub.
