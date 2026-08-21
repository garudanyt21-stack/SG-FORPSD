# SakthiGuru Website – Demo

## Included
- SakthiGuru logo-style entry page
- Mobile/email login screen
- OTP verification demo
- Customer-only file listing
- Customer download button
- Admin upload/delete panel
- Files assigned to a customer's mobile/email

## Demo
1. Open `index.html` in a browser.
2. Enter any mobile/email.
3. Demo OTP is `123456`.
4. To open the admin panel, press `Ctrl + Shift + A`.
5. Demo admin password: `SG_ADMIN_DEMO_2026`.

## Important for a real website
This is a front-end prototype. It stores files in browser local storage, so it is NOT suitable for production.
For a real SakthiGuru service, use:
- Backend authentication with real SMS/email OTP
- Admin-only authentication and authorization
- Secure cloud file storage
- Database mapping customer accounts to files
- Expiring/signed download links
- File-size/type validation
- HTTPS and rate limiting

Suggested production stack: Next.js/React + Node.js API + PostgreSQL + S3-compatible storage + an OTP provider.
