# DWCC Space Pass

DWCC Space Pass is a web-based facility and equipment reservation and resource management system developed using Laravel 13 for Divine Word College of Calapan (DWCC). It provides a central platform for submitting facility and equipment requests, processing approvals, managing reservations, handling private documents, and monitoring resource accountability.

The system supports campus resource management by organizing reservation requests, approval processes, facility usage, and equipment transactions within a Laravel-based web application.

## Main System Capabilities

1. **Facility and Equipment Requests**
   - Submit requests for campus facilities and equipment.
   - Manage requests through the system's approval process.
   - Maintain records of facility and equipment requests.

2. **Reservations and Scheduling**
   - Manage facility and equipment reservations.
   - Maintain reservation records for campus resources.
   - Support organized resource scheduling and usage tracking.

3. **Request Approvals**
   - Process submitted requests through the application's approval workflows.
   - Maintain request and approval records.
   - Support administrative oversight of reservation activities.

4. **Private Document Management**
   - Handle documents associated with system requests.
   - Store private request files through Laravel-managed private storage.
   - Restrict access to protected documents through application controls.

5. **Resource Accountability**
   - Maintain equipment and resource transaction records.
   - Support monitoring of resource usage and accountability.
   - Keep relevant records for facility and equipment management.

## Technology Stack and Local Environment

| Component | Technology |
|---|---|
| Local Development Environment | Laragon |
| Web Framework | Laravel 13 |
| Backend | PHP 8.3+ |
| Database | MySQL 8.0+ |
| Frontend | Laravel Blade and Vite-managed assets |
| Dependency Management | Composer and npm |
| Database Management | MySQL-compatible database tools |
| Version Control | Git and GitHub |

## System Requirements

- Windows 10 or Windows 11 (64-bit)
- Laragon with PHP 8.3 or newer
- MySQL 8.0 or newer
- Composer 2
- Node.js `^20.19.0` or `>=22.12.0`
- npm
- Git for Windows

The project uses `composer.lock` and `package-lock.json` to maintain consistent dependency versions. Use `composer install` and `npm ci` when setting up the project.

## Local Setup and Installation

### 1. Clone the Repository

Open Laragon Terminal and navigate to the `www` directory.

```bash
cd C:\laragon\www
git clone https://github.com/Nadine-hue/dwcc-space-pass.git
cd dwcc-space-pass
```

### 2. Start Laragon Services

Open Laragon and select **Start All** to start the required local services.

Check that the selected PHP and MySQL versions meet the project requirements.

### 3. Install Dependencies

Run:

```bash
composer install
npm ci
```

### 4. Configure the Environment

Create your local environment file:

```bash
Copy-Item .env.example .env
```

Generate the Laravel application key:

```bash
php artisan key:generate
```

Configure the database connection in `.env` using your own local database credentials.

Example:

```dotenv
APP_NAME="DWCC Space Pass"
APP_ENV=local
APP_DEBUG=true
APP_URL=http://127.0.0.1:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=dwcc_space_pass
DB_USERNAME=your_local_database_user
DB_PASSWORD=your_local_database_password
```

Do not commit your `.env` file or share local database credentials.

### 5. Prepare the Database

For an independent local development installation, create the database in MySQL and run:

```bash
php artisan config:clear
php artisan migrate
php artisan db:seed
```

The standard database seeder includes the project's reference data.

**For the prepared group-testing environment:** Follow the dedicated Shared Baseline Setup documentation instead. It uses a separate database provisioning procedure and must not be mixed with the independent development setup.

### 6. Build Frontend Assets

Run:

```bash
npm run build
```

### 7. Create the First Local System Administrator

Run:

```bash
php artisan spacepass:admin:create --local
```

Follow the interactive prompts to create a local administrator account.

### 8. Run the Application

Start the Laravel development server:

```bash
php artisan serve
```

Open your browser at:

http://127.0.0.1:8000

## Database and Data Management

DWCC Space Pass uses MySQL for application data.

Each developer must maintain an independent local database and environment configuration. Cloning the repository does not transfer another developer's database records, user accounts, uploaded documents, application key, or environment credentials.

The application uses Laravel migrations and seeders to manage database structure and reference data.

Do not run destructive database operations against an existing database without explicit authorization and an appropriate backup.

## Security and Data Protection

- Keep `.env` files, passwords, tokens, and database credentials private.
- Never commit database exports or personal documents.
- Keep private request documents inside Laravel-managed private storage.
- Do not expose private document storage through a public symbolic link.
- Use separate database credentials for each local environment.
- Follow the application's authorization and database safety requirements when modifying or testing the system.

## Documentation and Developer References

Additional project documentation is maintained in the repository:

- `docs/` – System, database, development, implementation, and technical documentation.
- `reference/developer-handoff/` – Developer handoff materials, requirements, and project references.
- `AGENTS.md` – Repository development and database safety instructions.

Refer to the relevant setup documentation before preparing a shared group-testing environment.

## Useful Artisan Commands

Clear cached configuration:

```bash
php artisan config:clear
```

Clear application caches:

```bash
php artisan optimize:clear
```

Clear compiled Blade views:

```bash
php artisan view:clear
```

Run database migrations:

```bash
php artisan migrate
```

Run database seeders:

```bash
php artisan db:seed
```

Inspect application routes:

```bash
php artisan route:list
```

Build frontend assets:

```bash
npm run build
```

---

**DWCC Space Pass**

Divine Word College of Calapan
Laravel-based Facility and Equipment Reservation and Resource Management System
