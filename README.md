# Justin Curphy Mini 360 Feedback Survey - Deployment Guide

This repository contains the online survey system for the Justin Curphy Mini 360 Feedback Survey, branded for Aspen Family Business Group.

## 1. Prerequisites
- A Hostinger (or similar) shared hosting account.
- A MySQL database.
- PHP 7.4 or higher with PDO and OpenSSL extensions enabled.

## 2. Library Installation
This project requires `dompdf/dompdf` for PDF generation and `phpmailer/phpmailer` for email delivery.
1. Run the following command in the project root:
   ```bash
   composer require dompdf/dompdf phpmailer/phpmailer
   ```
2. If Composer is not available on your hosting environment, download these libraries and place them in the `vendor/` directory, ensuring `vendor/autoload.php` is generated.

## 3. Database Setup
1. Log in to your Hostinger Control Panel (hPanel).
2. Go to **Databases** -> **MySQL Databases** and create a new database.
3. Once created, go to **phpMyAdmin** for that database.
4. Click on the **Import** tab and upload the `sql/schema.sql` file.

## 4. Configuration
### Database
Open `includes/db.php` and replace placeholders with your MySQL credentials:
- `DB_HOST`: Usually `localhost` on Hostinger.
- `DB_USER`, `DB_PASS`, `DB_NAME`: Your database details.

### Email (SMTP)
Open `includes/email_logic.php` and update the SMTP settings for Hostinger:
- `$mail->Host`: `smtp.hostinger.com`
- `$mail->Username`: Your email address (e.g., `donnel@aspenfamilybusiness.com`).
- `$mail->Password`: Your SMTP password.
- `$mail->Port`: `587`.

## 5. File Upload
Upload all files and folders to your website's public directory (usually `public_html`).

## 6. Generating Survey Links
1. Navigate to `https://yourdomain.com/generate_tokens.php?pw=aspen-360-admin` in your browser.
2. This script will generate 6 unique tokens and their corresponding links.
3. Copy these links and send them to the 6 respondents.
4. **Important:** After copying the links, delete `generate_tokens.php` from the server for security.

## 7. How it Works
- Each link is unique to a respondent and can only be used once to complete the survey.
- The survey is broken into 5 steps (A to E) with progress saving.
- Upon completion, a PDF report is generated and emailed to `donnel@aspenfamilybusiness.com` via SMTP.

## Support
For any questions or further modifications, please contact the developer.
