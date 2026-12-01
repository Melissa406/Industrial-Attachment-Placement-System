# Industrial Attachment Placement System (IAPS)

IAPS is a web-based industrial attachment application and placement platform. It connects students with organizations, allowing applications to be submitted, reviewed, approved or rejected, and tracked through placement.

The project supports three user roles:

- **Students**: create accounts, browse organizations, submit attachment applications, upload a CV and attachment letter, track application decisions, and confirm placements.
- **Organizations**: review applications assigned to them, make decisions, manage organization details, view statistics, and communicate with students.
- **System administrators**: manage students, organizations, universities, application deadlines, important dates, complaints, and placement activity.

## Features

- Public landing page and registration options
- Separate student, organization-administrator, and system-administrator authentication
- Password hashing and PHP session-based authorization
- Student attachment applications with:
  - Academic and personal details
  - Technical skills
  - A choice of three organizations
  - CV and attachment letter uploads
- Application rounds and reapplication support
- Configurable application opening and closing dates
- Organization application approval, rejection, and placement confirmation workflows
- Student application and complaint tracking
- System-admin and organization-admin complaint handling
- Important-date and notification management
- Responsive dashboards built with HTML, CSS, JavaScript, PHP, and Font Awesome

## Technology Stack

- **Frontend:** HTML5, CSS3, JavaScript
- **Backend:** PHP with PDO
- **Database:** PostgreSQL
- **Web server:** Apache (for example, through XAMPP)
- **Icons:** Font Awesome

## Project Structure

```text
.
├── home.html
├── Admin/
│   ├── html/                 # System-admin pages
│   └── php/                  # System-admin endpoints and dashboard
├── organization-admin/
│   ├── html/                 # Organization-admin pages
│   └── php/                  # Organization-admin endpoints
├── student/
│   ├── html/                 # Student-facing pages
│   └── php/                  # Student endpoints and database connection
├── scripts/                  # Frontend JavaScript
├── styles/                   # Stylesheets and Font Awesome assets
├── images/                   # Public images and icons
├── private_uploads/          # Uploaded CVs and attachment letters
├── attachment_letters/       # Attachment letter assets
└── Final Project PostgreSQL.session.sql
```

## Prerequisites

Install the following:

1. PHP 8 or newer
2. PostgreSQL 14 or newer
3. Apache or another PHP-capable web server
4. PHP PDO PostgreSQL driver (`pdo_pgsql`)

When using XAMPP on Windows, enable `pdo_pgsql` in `php.ini` and restart Apache.

## Database Setup

The database schema is documented in `Final Project PostgreSQL.session.sql`. Create a PostgreSQL database named `final_project`:

```sql
CREATE DATABASE final_project;
```

Open the project SQL file and execute the `CREATE TABLE` statements and any `ALTER TABLE` statements in a PostgreSQL client such as pgAdmin or `psql`. The file also contains a table for application settings and a default closing date example.

The application expects a PostgreSQL connection through `student/php/db.php`:

```php
$host = "localhost";
$port = 5432;
$dbname = "final_project";
$username = "postgres";
$password = "your-postgres-password";
```

Replace the placeholder credentials with values for your local PostgreSQL installation. The current database configuration should not be committed with a real password.

For a more secure setup, move database credentials into environment variables or a server configuration file and update `db.php` accordingly.

## Running the Project

### XAMPP on Windows

1. Copy or place this project in your Apache document root, such as:

   ```text
   C:\xampp\htdocs\Final Project
   ```

2. Confirm that PostgreSQL is running.
3. Create the `final_project` database and execute the schema statements.
4. Start Apache from the XAMPP control panel.
5. Open the public landing page:

   ```text
   http://localhost/Final%20Project/home.html
   ```

### Entry Points

- Public home: `home.html`
- Student login: `student/html/login.html`
- Student registration: `student/html/create_account.html`
- System-admin login: `Admin/html/login.html`
- Organization-admin login: `organization-admin/html/login.html`

## File Upload Configuration

Student applications accept PDF, DOC, and DOCX files and limit each document to 5 MB. The CV and attachment letter are stored as randomly named files in `private_uploads/`.

The upload destination in `student/php/submit_application.php` is currently an absolute Windows path:

```php
C:\Users\PC\Documents\projects\Final Project\private_uploads
```

Update it to match the location of this project on the server, or use a path relative to `submit_application.php`. The upload directory must be writable by Apache/PHP.

## Database Tables

The main database entities include:

- `applicant_signup` — student accounts
- `applications` — submitted student application details
- `applicant_skills` — student technical skills
- `institutions` — organizations
- `organization_admin` — organization user accounts
- `system_admin` — system administrators
- `universities` — institutions where students study
- `organization_application` — organization decisions for an application round
- `application_rounds` — repeatable application rounds
- `student_placements` — confirmed placements
- `application_settings` — application opening and closing dates
- `important_dates` — scheduled system events
- `complaints` — student complaints and administrator responses

## Security and Deployment Notes

- Do not expose `private_uploads/` through a public web directory.
- Replace the hardcoded PostgreSQL password in `student/php/db.php` before deployment.
- Rotate any database credentials that have already been shared or committed.
- Serve the application over HTTPS in a production environment.
- Restrict Apache access to project directories and server configuration files.
- Keep uploaded documents outside the public document root when possible.

## Development Notes

- The system uses server-side PHP sessions for authentication and role information.
- AJAX and `fetch` requests are used for form submissions and dashboard updates.
- Several dashboards load content into an iframe.
- The SQL session file should be used to provision a local database, but an empty database may require the statements to be run manually in the correct order.

## License

No license file is currently included. All rights remain with the project author unless a license is added.
