# DWCC Space Pass

DWCC Space Pass is a web-based facility and equipment reservation and resource management system developed using Laravel 13 for Divine Word College of Calapan (DWCC). It provides a central platform for submitting facility and equipment requests, processing approvals, managing reservations, and monitoring resource availability.

## Features

- **Facility and Equipment Requests** – Allows students, faculty, and staff to submit facility and equipment requests.
- **Request Approval** – Provides an approval process for reviewing and managing submitted requests.
- **Reservation Management** – Helps authorized personnel manage schedules and reservations.
- **Resource Management** – Supports the management of available facilities and equipment.
- **User Management** – Provides role-based access for students, faculty, staff, and administrators.
- **Request Monitoring** – Allows users to monitor the status of their submitted requests.

## Technology Stack

- **Framework:** Laravel 13
- **Backend:** PHP
- **Frontend:** Blade, JavaScript, Tailwind CSS, and Vite
- **Database:** MySQL
- **Development Environment:** Laragon
- **Package Managers:** Composer and npm
- **Version Control:** Git and GitHub

## Requirements

Install the following software before setting up the project:

- Windows 10 or Windows 11 (64-bit)
- [Laragon](https://laragon.org/)
- PHP 8.3 or later
- [Composer](https://getcomposer.org/)
- [Node.js](https://nodejs.org/)
- [Git](https://git-scm.com/)
- [Visual Studio Code](https://code.visualstudio.com/)
- MySQL 8.0 or later

## Installation and Setup

Follow these instructions to install DWCC Space Pass on a local Windows computer for the first time.

### 1. Clone the Repository

Open PowerShell and navigate to the Laragon `www` directory.

```powershell
cd C:\laragon\www
```

Clone the repository:

```powershell
git clone https://github.com/Nadine-hue/dwcc-space-pass.git
```

Navigate to the project directory:

```powershell
cd dwcc-space-pass
```

Open the project in Visual Studio Code:

```powershell
code .
```

### 2. Start Laragon

1. Open Laragon.
2. Start Apache and MySQL.
3. Check that the MySQL service is running.

### 3. Install Project Dependencies

Open the integrated terminal in Visual Studio Code and run:

```powershell
.\setup.ps1 -InstallDependencies
```

This setup command prepares the project's dependencies and frontend assets.

If PowerShell prevents the script from running, open PowerShell in the project directory and use the execution policy permitted by your computer or institution. Do not change the computer-wide execution policy unnecessarily.

### 4. Configure the Environment

Check whether the project contains a `.env` file.

If it does not, create one from the example file:

```powershell
Copy-Item .env.example .env
```

Open `.env` and configure the application URL:

```env
APP_URL=http://127.0.0.1:8001
```

Configure the MySQL connection:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=dwcc_space_pass_fresh
DB_USERNAME=dwcc_baseline
DB_PASSWORD=your_baseline_password
```

Use the database credentials created for the project. Do not leave a real database password in a public repository.

For local email testing, use the project's log-based mail configuration:

```env
MAIL_MAILER=log
MAIL_FROM_ADDRESS="no-reply@dwcc.edu.ph"
MAIL_FROM_NAME="${APP_NAME}"
```

Save the `.env` file.

### 5. Prepare the Database

Open Laragon's database management tool or phpMyAdmin.

Create the project database:

```sql
CREATE DATABASE dwcc_space_pass_fresh;
```

The project uses separate database accounts for initialization and normal application operations:

- **dwcc_baseline** – Used during the guarded database initialization process.
- **dwcc_runtime** – Used by the application during normal operation.

Create and configure these accounts using the database permissions specified by the project's setup requirements. Use separate passwords for each account.

Do not use the MySQL root account as the application's permanent database account.

### 6. Initialize the Database

Return to the project terminal and run:

```powershell
.\setup.ps1 -Initialize
```

Follow the initialization process.

The project uses a guarded database initialization procedure. Do not replace it with commands such as:

```powershell
php artisan migrate:fresh
```

Do not manually reset or delete the database to resolve initialization problems. These actions can remove existing records.

After successful initialization, update the database credentials in `.env` to use the runtime account:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=dwcc_space_pass_fresh
DB_USERNAME=dwcc_runtime
DB_PASSWORD=your_runtime_password
```

Save the file.

### 7. Generate the Application Key

If the setup process has not generated an application key, run:

```powershell
php artisan key:generate
```

Do not replace an existing application key on a database that already contains application data.

### 8. Run the Application

Start the Laravel development server:

```powershell
php artisan serve --host=127.0.0.1 --port=8001
```

Open your browser and visit:

**http://127.0.0.1:8001**

DWCC Space Pass should now be accessible on your local computer.

## First-Time System Usage

After starting the application, users can access DWCC Space Pass through their browser.

### Student Registration

1. Open the DWCC Space Pass login page.
2. Select the registration option.
3. Enter the required account information.
4. Register using an official DWCC email address ending in `@dwcc.edu.ph`.
5. Submit the registration form.
6. Complete the email verification process if requested.

For local testing, email messages use the configured log-based mail system rather than being sent to a real inbox. Check the application's configured mail log to retrieve verification details.

**Note:** The default demo-account setup may use the `@spacepass.test` domain. These are local testing accounts, not official DWCC email accounts. The demo-account configuration must be adjusted before using those accounts to represent institutional users.

### Faculty and Staff Accounts

Faculty and staff accounts follow the account creation and access process configured by the system administrator.

Users should use the credentials provided to them and follow the applicable account verification process.

### Submitting a Facility or Equipment Request

1. Log in to your account.
2. Open the request section.
3. Select the facility or equipment you need.
4. Enter the required reservation information.
5. Review your request.
6. Submit the request.
7. Check your account to monitor its status.

### Reviewing and Managing Requests

Authorized personnel can access the management features available to their assigned roles.

Depending on their permissions, they can:

- Review submitted requests.
- Approve or reject requests.
- Manage facility and equipment records.
- Monitor reservation schedules.
- Track request information.

## Running the Project Again

After completing the initial installation, you do not need to repeat the dependency installation or database initialization steps every time.

To run DWCC Space Pass again:

1. Open Laragon.
2. Start Apache and MySQL.
3. Open the project folder in Visual Studio Code.
4. Open the integrated terminal.
5. Run the development server:

```powershell
php artisan serve --host=127.0.0.1 --port=8001
```

6. Visit:

**http://127.0.0.1:8001**

Keep the terminal running while using the application.

## Database Information

DWCC Space Pass uses MySQL to store its application data, including:

- User accounts and roles
- Facility records
- Equipment records
- Reservation requests
- Approval records
- Reservation schedules
- Other system-related information

The project separates database initialization access from normal application access.

Do not run database reset commands on a database containing records that you want to keep.

## Troubleshooting

### MySQL Connection Error

- Check that MySQL is running in Laragon.
- Verify the database name, username, and password in `.env`.
- Check that the database accounts have the required permissions.

### Application Key Error

If the application reports that the key is missing, run:

```powershell
php artisan key:generate
```

Only generate a new key when setting up a new installation without an existing application key.

### Dependencies Are Missing

Run the dependency setup command again:

```powershell
.\setup.ps1 -InstallDependencies
```

### Frontend Assets Are Not Loading

Run:

```powershell
npm run build
```

Then refresh the browser.

### Configuration Changes Are Not Applied

Clear the Laravel configuration cache:

```powershell
php artisan config:clear
```

### Application Cannot Access the Database

Check the `.env` database settings and confirm that the runtime database account can access the project database.

After changing `.env`, clear the configuration cache:

```powershell
php artisan config:clear
```

## Repository

**GitHub:** https://github.com/Nadine-hue/dwcc-space-pass

## Project Information

| Information | Details |
|---|---|
| Project Name | DWCC Space Pass |
| Institution | Divine Word College of Calapan |
| Framework | Laravel 13 |
| Backend | PHP |
| Frontend | Blade, JavaScript, Tailwind CSS, Vite |
| Database | MySQL |
| Development Environment | Laragon |