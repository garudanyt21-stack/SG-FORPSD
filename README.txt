SG-PSD FILES - CPANEL INSTALLATION

1. Create a MySQL database in cPanel.
2. Create a MySQL database user and grant ALL PRIVILEGES to the database.
3. Open phpMyAdmin and import database.sql.
4. Edit config.php:
   DB_NAME, DB_USER, DB_PASS and SITE_URL.
5. Upload the complete SG-PSD-FILES folder to public_html.
6. Make sure storage/psd and storage/previews are writable by PHP.
   Typical permissions: 0750/0755 depending on your hosting.
7. Visit:
   https://YOUR-DOMAIN.com/admin/create-admin.php
8. IMPORTANT: edit the password in create-admin.php before visiting it.
9. After the admin is created, DELETE admin/create-admin.php.
10. Admin login:
   https://YOUR-DOMAIN.com/admin/login.php

PHP:
- PHP 8.1+ recommended
- MySQL 5.7+/8.x or MariaDB equivalent
- Enable PDO MySQL and file uploads.

UPLOAD LIMIT:
The application allows up to 500 MB, but PHP/cPanel may have lower limits.
In cPanel MultiPHP INI Editor, adjust upload_max_filesize and post_max_size if your host permits it.

NOTES:
- PSD/ZIP files are stored in storage/psd and blocked from direct web access.
- Downloads are routed through download.php so download counts can be recorded.
- This starter includes free/premium flags but does not implement payment processing.
- For paid downloads, add a payment provider and server-side entitlement checks before release.
