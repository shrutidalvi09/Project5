# Society Management System (SMS)

A PHP-based web application for managing the day-to-day operations of a residential society/apartment complex. It automates flat management, billing, complaints, visitor logging, security, and community communication across three role-based portals: **Admin**, **User (Resident)**, and **Security**.

## Scope

Society Management System streamlines the activities and events of a housing society, replacing manual/paper-based processes. It gives society administrators, residents, and security staff a shared platform to view, store, and manage flats, bills, complaints, visitors, and community announcements.

## Features

### Common
- Role-based login for Admin, User, and Security, with "Forgot Password" / email verification support

### Admin Portal
- Flat & flat-area management
- Bill generation and management (with PDF bill/receipt viewing)
- Additional charges management
- Allotments (assigning flats to residents)
- Complaint tracking (total / in-progress / resolved / unresolved)
- Visitor management
- Security staff management
- Amenities & amenity bookings
- Shoutbox (community announcements)
- Dashboard with charts (via Chart.js)
- Admin profile & settings

### User (Resident) Portal
- View & pay bills, view receipts and additional charges
- Raise and track complaints
- Add and manage visitors
- View security details
- Amenities booking
- Shoutbox / community feed
- Dashboard & profile management

### Security Portal
- Visitor entry logging
- Profile & settings management

## Tech Stack

| Layer | Technology |
|---|---|
| Backend | PHP |
| Database | MySQL (`sms` database, via `mysqli`) |
| Frontend | HTML, CSS, Bootstrap (SB Admin 2 template), jQuery |
| Charts | Chart.js |
| Tables | DataTables |
| Icons | Font Awesome |
| PDF Generation | [Dompdf](https://github.com/dompdf/dompdf) (`PdfUtils/`) |
| Email | [PHPMailer](https://github.com/PHPMailer/PHPMailer) (`MailUtils/`) |
| Dependency Management | Composer |

## Project Structure

```
Project5-master/
├── admin/                # Admin portal (flats, bills, complaints, visitors, security, etc.)
├── user/                 # Resident portal (bills, complaints, visitors, amenities, etc.)
├── security/             # Security staff portal
├── errorpages/           # Custom 401 / 404 error pages
├── BillUploads/          # Uploaded/generated bill PDFs
├── ReceiptUploads/       # Uploaded/generated receipt PDFs
├── MailUtils/            # PHPMailer integration for sending emails
├── PdfUtils/             # Dompdf integration for generating PDFs
├── scripts/
│   └── seed_passwords.php  # Utility script for seeding/hashing passwords
├── vendor/                # Front-end assets (Bootstrap, jQuery, Chart.js, DataTables, Font Awesome, fonts, images)
├── config.php             # Database connection & app configuration
├── login.php               # Main login entry point
├── forgotpass.php          # Password recovery
├── index.html               # Landing page
├── sms.sql                   # Database schema & seed data
└── README.md
```

## Database Schema

The application uses a MySQL database named `sms` (see `sms.sql`) with the following tables:

- `admin` — administrator accounts
- `securitylogin` — security staff accounts
- `flats` — flat/unit records
- `flatarea` — flat area details
- `allotments` — resident-to-flat assignments
- `bill_queue` / `bills_paid` — bill generation and payment tracking
- `additional_charges` — extra charges applied to flats
- `complaints` / `complainttypes` — complaint records and categories
- `visitors` — visitor log entries
- `security` — security staff details
- `shoutbox` — community announcements/messages

## Getting Started

### Prerequisites

- PHP 7.4+ (with `mysqli` extension enabled)
- MySQL / MariaDB
- [XAMPP](https://www.apachefriends.org/) (or any Apache + PHP + MySQL stack)
- [Composer](https://getcomposer.org/) (for `MailUtils` and `PdfUtils` dependencies)

### Installation

1. **Clone/copy the project** into your local server's web root, e.g. `C:/xampp/htdocs/society-management-system`.

2. **Create the database** and import the schema:
   ```bash
   mysql -u root -p -e "CREATE DATABASE sms"
   mysql -u root -p sms < sms.sql
   ```

3. **Configure the database connection** in `config.php`:
   ```php
   $servername = "localhost";
   $username   = "root";
   $password   = "";
   $dbname     = "sms";
   ```
   Update the `$base_dir` path to match your local uploads directory:
   ```php
   $base_dir = "C:/xampp/uploads/society-management-system\\";
   ```
   Make sure this directory exists and is writable, as it's used for storing uploaded bills/receipts.

4. **Install PHP dependencies** for the mail and PDF utilities:
   ```bash
   cd MailUtils && composer install
   cd ../PdfUtils && composer install
   ```

5. **Configure email settings** (optional, for password recovery/notifications) by uncommenting and updating the SMTP settings in `config.php`:
   ```php
   ini_set('SMTP', "smtp.gmail.com");
   ini_set('smtp_port', "25");
   ini_set('sendmail_from', "your-email@gmail.com");
   ```

6. **Start Apache and MySQL** via XAMPP (or your preferred stack).

7. **Access the application** in your browser:
   ```
   http://localhost/society-management-system/
   ```

### Login Portals

| Portal | Path |
|---|---|
| Landing page | `/index.html` |
| Admin login | `/admin/login.php` |
| User login | `/user/login.php` |
| Security login | `/security/login.php` |

> Check `sms.sql` for seed credentials, or use `scripts/seed_passwords.php` to set/hash initial passwords.

## Notes

- The `config.php` file contains hardcoded local database credentials and a Windows-style file path (`C:/xampp/...`) — update these for your environment before deployment.
- Uploaded bills and receipts are stored in `BillUploads/` and `ReceiptUploads/` respectively.
- `temp.php` and `temp2.php` appear to be scratch/testing files and may not be needed in production.
- For production deployment, move sensitive configuration (DB credentials, SMTP credentials) out of source control and into environment variables or a secure config file.

## License

No license specified. Add a license file if you intend to distribute or open-source this project.
