# pt_frontend — Price Transparency Web Application
 
> A Laravel 8 server-rendered web application that lets users search, compare, and save healthcare procedure costs across doctors, hospitals, clinics, and medications — with role-based access for patients, agents, and administrators.
 
---
 
## Table of Contents
 
- [Overview](#overview)
- [Tech Stack](#tech-stack)
- [Project Structure](#project-structure)
- [Routes](#routes)
- [Controllers](#controllers)
- [Views (Blade Pages)](#views-blade-pages)
- [Models & Database](#models--database)
- [Roles & Permissions](#roles--permissions)
- [Authentication & Security](#authentication--security)
- [External Service Integrations](#external-service-integrations)
- [Features List](#features-list)
- [Environment Variables](#environment-variables)
- [Local Setup](#local-setup)
- [Docker](#docker)
- [Admin Bootstrap (Local)](#admin-bootstrap-local)
- [Asset Pipeline](#asset-pipeline)
- [Known Issues](#known-issues)
 
---
 
## Overview
 
`pt_frontend` is a **server-rendered Laravel web app** that serves as the user-facing layer of the Price Transparency platform. It acts as a BFF (Backend for Frontend) — the browser communicates only with this app, while this app proxies data requests to the `pt_backend` REST API and an external Elasticsearch search microservice.
 
Key user flows:
- **Public users** search for procedures, doctors, hospitals, and medications.
- **Authenticated patients** save selections, create lists, and submit help hotline requests.
- **Agents** manage help hotline tickets.
- **Administrators** manage users, roles, permissions, and hotline tickets.
 
---
 
## Tech Stack
 
| Technology | Version | Purpose |
|-----------|---------|---------|
| PHP | ^7.3 \| ^8.0 | Server runtime |
| Laravel | ^8.12 | Web framework |
| Laravel UI | ^3.2 | Auth scaffolding |
| Laratrust | ^6.3 | Roles & permissions RBAC |
| LaravelCollective/HTML | ^6.2 | Form & HTML helpers |
| mews/captcha | ^3.2 | Captcha for auth forms |
| brian2694/laravel-toastr | ^5.56 | Flash notifications |
| Guzzle HTTP | ^7.2 | HTTP client for backend API calls |
| aws/aws-sdk-php | ^3.199 | AWS Secrets Manager integration |
| Bootstrap | ^4.6.0 | UI framework |
| jQuery | ^3.6 | Client-side interactivity |
| axios | ^0.21 | AJAX requests |
| Laravel Mix | ^6.0.6 | Asset bundling |
| MySQL | — | Frontend application database |
 
---
 
## Project Structure
 
```
pt_frontend/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Auth/                          # Login, register, password reset, email verify
│   │   │   ├── Admin/                         # Admin panel controllers
│   │   │   │   ├── HomeController.php         # Admin dashboard
│   │   │   │   ├── UserController.php         # User management CRUD
│   │   │   │   ├── RoleController.php         # Role management
│   │   │   │   ├── PermissionController.php   # Permission management
│   │   │   │   └── HelpHotlineController.php  # Admin hotline management
│   │   │   ├── PageController.php             # Home, static pages, Elasticsearch routes
│   │   │   ├── ProcedureController.php        # Procedure search, detail, comparison
│   │   │   ├── DoctorController.php           # Doctor search and detail
│   │   │   ├── ClinicController.php           # Clinic/hospital listing and detail
│   │   │   ├── HospitalController.php         # Hospital-specific routes
│   │   │   ├── MedicationController.php       # Medication search and detail
│   │   │   ├── ItemController.php             # Saved items management
│   │   │   ├── SavedListController.php        # Saved lists management
│   │   │   ├── HelpHotlineController.php      # Patient help requests and file uploads
│   │   │   ├── ProfileController.php          # User profile
│   │   │   ├── TwoFactorController.php        # 2FA verification
│   │   │   ├── ExpiredPasswordController.php  # Password expiry enforcement
│   │   │   └── InitController.php             # Admin bootstrap and captcha refresh
│   │   └── Middleware/
│   │       ├── TwoFactorAuthentication.php    # Enforces 2FA completion
│   │       └── PasswordExpired.php            # Redirects if password has expired
│   ├── Models/
│   │   ├── User.php
│   │   ├── Person.php
│   │   ├── Role.php
│   │   ├── Permission.php
│   │   ├── HelpHotline.php
│   │   ├── HelpHotlineFile.php
│   │   ├── File.php
│   │   ├── SavedItem.php
│   │   ├── SaveList.php
│   │   └── SaveListItem.php
│   ├── Repository/
│   │   ├── ElasticSearch.php     # Client for external search microservice
│   │   └── Procedure.php         # Checks procedure existence via backend API
│   └── Helpers/
│       └── helpers.php           # checkRequestResponse, routeDecider, urlFixer, csvToArray, etc.
├── config/
│   ├── laratrust.php             # RBAC configuration
│   ├── laratrust_seeder.php      # Role definitions: administrator, agent, patient
│   ├── database.php              # MySQL + AWS Secrets Manager
│   └── mail.php                  # Mail + AWS Secrets Manager
├── database/
│   └── migrations/               # All frontend DB schema migrations
├── resources/
│   └── views/
│       ├── pages/                # Main Blade page views
│       │   └── _partials/        # Reusable Blade components
│       ├── auth/                 # Login, register, password views
│       └── admin/                # Admin panel views
├── routes/
│   ├── web.php                   # Main public and patient routes
│   ├── admin.php                 # Admin/agent routes
│   └── api.php                   # Minimal: GET /api/user (auth:api only)
├── public/
│   ├── html/assets/              # Pre-built Bootstrap, jQuery, DataTables CSS/JS
│   ├── js/                       # Page-specific scripts (procedure.js, doctor.js, etc.)
│   ├── zip_code_database.csv/json # ZIP code lookup data
│   └── us_states.json            # US states reference data
├── Dockerfile
├── run.sh
└── env.docker
```
 
---
 
## Routes
 
### Public / Unauthenticated (`routes/web.php`)
 
| Method | Route | Controller | Description |
|--------|-------|-----------|-------------|
| GET | `/` | `PageController@home` | Landing page with CPT categories |
| GET | `/faqs` | `PageController@faqs` | FAQ page |
| GET | `/about-us` | `PageController@aboutUs` | About page |
| GET | `/privacy-policy` | `PageController@privacyPolicy` | Privacy policy |
| GET | `/terms-of-use` | `PageController@termsOfUse` | Terms of use |
| GET | `/health-check` | `HealthCheckController@index` | Health check for load balancer |
| POST | `/refresh-captcha` | `InitController@refreshCaptcha` | Refresh captcha image |
| GET/POST | `/login`, `/register`, `/password/*`, `/email/*` | Auth controllers | Standard Laravel auth flows |
 
### Elasticsearch / AJAX Routes (public, CSRF-protected)
 
| Method | Route | Purpose |
|--------|-------|---------|
| POST | `/elasticsearch/cdm-suggestion` | Procedure typeahead suggestions |
| POST | `/elasticsearch/hospital-suggestion` | Hospital typeahead suggestions |
| POST | `/elasticsearch/hospital-list` | Hospital listing from search service |
| POST | `/elasticsearch/find` | General search |
| POST | `/elasticsearch/geo-box-hospitals` | Hospitals within a geographic bounding box |
| POST | `/elasticsearch/geo-box-procedures` | Procedures within a geographic bounding box |
| POST | `/doctor/list` | Doctor listing |
| POST | `/clinic/procedures` | Clinic procedure listing |
 
### Authenticated Patient Routes (`routes/web.php`, middleware: `auth`, `twoFactor`, `password_expired`)
 
| Method | Route | Controller | Description |
|--------|-------|-----------|-------------|
| GET | `/saved-selection` | `ItemController@index` | View saved items |
| POST | `/saved-selection/notes` | `ItemController@notes` | Add notes to a saved item |
| DELETE | `/saved-selection/{id}` | `ItemController@delete` | Remove a saved item |
| POST | `/saved-selection/submit` | `ItemController@submit` | Submit saved selection |
| GET/POST | `/save-list/*` | `SavedListController` | Create, update, manage saved lists |
| GET/POST | `/help-hotline` | `HelpHotlineController` | Submit and view help requests |
| GET/POST | `/my-files` | `HelpHotlineController` | Upload, rename, delete files |
| GET/POST | `/profile` | `ProfileController` | View and update profile |
| GET/POST | `/two-factor` | `TwoFactorController` | Complete 2FA verification |
| GET/POST | `/change-password` | `ExpiredPasswordController` | Update expired password |
 
### Admin / Agent Routes (`routes/admin.php`, prefix: `{role}`)
 
| Method | Route | Controller | Description |
|--------|-------|-----------|-------------|
| GET | `admin/dashboard` | `Admin\HomeController@index` | Admin dashboard |
| GET/POST | `admin/users` | `Admin\UserController` | User listing, create, edit, delete |
| GET | `admin/agents` | `Admin\UserController@agents` | Agent listing |
| GET/POST | `admin/roles` | `Admin\RoleController` | Role management |
| GET/POST | `admin/permissions` | `Admin\PermissionController` | Permission management |
| GET/POST | `admin/help-hotline` | `Admin\HelpHotlineController` | Hotline listing, assign, status changes |
| GET | `agent/help-hotline/assigned` | `Admin\HelpHotlineController` | Agent's assigned tickets |
 
---
 
## Controllers
 
### `PageController`
Central hub for the home page, static pages, ZIP code data, and all Elasticsearch-backed AJAX routes. Calls `App\Repository\ElasticSearch` for search microservice requests and `Http::get(BACKEND_URL . '/api/v1/cpt-category')` for CPT categories on the home page.
 
### `ProcedureController`
Handles procedure search, listing, detail, comparison, and insurance data pages. Proxies all data via `Http::get/post` to the backend API routes (`/procedure-list`, `/procedure-detail`, `/get-procedure-comparison`, etc.).
 
### `DoctorController`
Doctor search, detail pages, and hospital association views. Calls backend `/doctor/*` endpoints.
 
### `ClinicController` / `HospitalController`
Clinic and hospital listing, detail, and procedure-within-hospital views. Uses both backend API calls and the Elasticsearch search microservice.
 
### `MedicationController`
Medication search and detail pages. Proxies to backend `/medication-get` and `/medication-find`.
 
### `ItemController`
Manages saved items for authenticated patients — add notes, delete, and submit saved selections. Interacts with the `SavedItem` model and frontend DB only.
 
### `SavedListController`
CRUD for named saved lists and their items (`SaveList`, `SaveListItem` models). Stores optional `lat`, `long`, and `price` per item.
 
### `HelpHotlineController`
Patient-facing: submit help requests (type, phone, notes), upload files, rename/delete files. Admin-facing (`Admin\HelpHotlineController`): list all requests, search, assign to agent, update status.
 
### `ProfileController`
View and update user profile fields (name, phone, picture, insurance info, password).
 
### `InitController`
Local-only bootstrap routes: create app config, register initial admin user, refresh captcha.
 
---
 
## Views (Blade Pages)
 
All main views are under `resources/views/pages/`.
 
| View | Purpose |
|------|---------|
| `home.blade.php` | Landing page with CPT category browsing |
| `search-doc-and-procedure.blade.php` | Combined doctor and procedure search |
| `clinic.blade.php` | Clinic/hospital listing and detail |
| `doctor.blade.php` | Doctor search results |
| `doctor-info-detail.blade.php` | Full doctor detail page |
| `doctor-detail-popup.blade.php` | Doctor detail modal/popup |
| `procedure-list-panel.blade.php` | Procedure listing panel |
| `procedure-detail-popup.blade.php` | Procedure detail modal |
| `insurance-data.blade.php` | Insurance pricing view |
| `comparison-popup.blade.php` | Procedure cost comparison UI |
| `comparison-popup-procedure-portion.blade.php` | Procedure portion of comparison |
| `saved-selection.blade.php` | Patient saved items |
| `help-hotline.blade.php` | Patient help request form |
| `files.blade.php` | Patient uploaded files (my-files) |
| `profile.blade.php` | User profile page |
| `faqs.blade.php` | FAQ static page |
| `about-us.blade.php` | About static page |
| `privacy-policy.blade.php` | Privacy policy |
| `terms-of-use.blade.php` | Terms of use |
 
### Partials (`resources/views/pages/_partials/`)
 
Reusable fragments including hospital list, doctors list, medication list/popup, geo bounding map, save list item, procedure comparison portions, and more.
 
---
 
## Models & Database
 
The frontend maintains its **own MySQL database** for user management, sessions, help hotline, and saved data. This is separate from the clinical database used by the backend.
 
### Migrations Summary
 
| Table | Purpose |
|-------|---------|
| `users` | Auth: names, email, password, 2FA fields, status, person_id, insurance, picture, phone |
| `password_resets` | Laravel password reset tokens |
| `roles` | Laratrust role definitions |
| `permissions` | Laratrust permission definitions |
| `role_user` | User ↔ role pivot |
| `permission_user` | User ↔ permission pivot |
| `permission_role` | Role ↔ permission pivot |
| `people` | Person/contact/health status fields linked from `users.person_id` |
| `help_hotlines` | Patient help requests: type, phone, status, assignment, priority, notes |
| `files` | Uploaded file metadata |
| `help_hotline_files` | Links help hotline rows to files |
| `saved_items` | Saved doctor/procedure/hospital entries per user (with notes) |
| `save_lists` | Named saved lists per user |
| `save_list_items` | Items in a list with optional lat, long, price |
| `password_histories` | Password reuse and expiry tracking |
| `sessions` | Database-backed session storage |
| `failed_jobs` | Laravel queue failure log |
 
### Key Model Relationships
 
```
User
├── person()           → Person
├── passwordHistories() → PasswordHistory[]
├── lists()            → SaveList[]
│   └── items()        → SaveListItem[]
├── savedItems()       → SavedItem[]
└── Laratrust roles/permissions (via pivot tables)
 
HelpHotline
└── files()            → HelpHotlineFile[] → File[]
```
 
---
 
## Roles & Permissions
 
Managed by **Laratrust** (`santigarcor/laratrust ^6.3`). Roles are defined in `config/laratrust_seeder.php`.
 
| Role | Access Level |
|------|-------------|
| `patient` | Saved selections, help hotline, save lists, profile, 2FA |
| `agent` | Patient access + assigned help hotline ticket management |
| `administrator` | Full access: users, roles, permissions, all hotline tickets |
 
> The seeder defines roles but does **not** create default users (`create_users: false` in config). Run `php artisan db:seed` to seed roles only. Create users manually or via the admin bootstrap routes.
 
---
 
## Authentication & Security
 
### Standard Auth
Laravel UI scaffolding — login, registration, password reset, email verification via `Auth/` controllers.
 
### Two-Factor Authentication (2FA)
- Enabled via `TWO_FACTOR_AUTH=true` in `.env`.
- On login, `LoginController` sends a `TwoFactorCode` notification (email/SMS).
- `TwoFactorAuthentication` middleware enforces 2FA completion before accessing protected routes.
- `TwoFactorController` handles code verification.
 
### Password Expiry
- `PasswordExpired` middleware checks if password age exceeds `PASSWORD_EXPIRY_DAYS`.
- `ExpiredPasswordController` handles forced password reset.
- Password history tracked in `password_histories` table to prevent reuse.
 
### Captcha
Applied to auth forms via `mews/captcha`. Refreshable without page reload via `POST /refresh-captcha`.
 
### Session Security
- `SESSION_DRIVER=database` — sessions stored in `sessions` table.
- `SESSION_SECURE_COOKIE` — set `true` in production (HTTPS only).
 
---
 
## External Service Integrations
 
### 1. Backend Price API (`BACKEND_URL`)
All pricing and facility data comes from the `pt_backend` API. The frontend uses `Illuminate\Support\Facades\Http` to call `{BACKEND_URL}/api/v1/*` from within PHP controllers.
 
Example call from `ProcedureController`:
```php
$response = Http::get(env('BACKEND_URL') . '/api/v1/procedure-detail/' . $id);
```
 
### 2. Elasticsearch Search Microservice (`SEARCH_URL`)
Handled by `App\Repository\ElasticSearch`. Posts to `{SEARCH_URL}/api/v1/{endpoint}`.
 
| Endpoint | Purpose |
|----------|---------|
| `description-suggestion` | Procedure typeahead |
| `hospital-get` | Hospital search |
| `hospital-suggestion` | Hospital typeahead |
| `geo-box-procedures` | Procedures in geographic bounds |
| `geo-box-hospitals` | Hospitals in geographic bounds |
 
> This service is **not included** in either repo and must be running separately.
 
### 3. AWS Secrets Manager
Used in production to retrieve database credentials (`config/database.php`) and mail credentials (`config/mail.php`) from AWS Secrets Manager instead of plain `.env` values.
 
---
 
## Features List
 
### Public (No Login Required)
- Home page with CPT category browsing
- Procedure search: radius-based, by ZIP, by state, by CPT code
- Procedure detail with cost breakdown and insurance data
- Procedure cost comparison across hospitals
- Doctor search and detail with hospital associations
- Clinic/hospital search, listing, and detail
- Medication search (NDC) and detail
- Elasticsearch-powered typeahead for procedures and hospitals
- Geographic bounding box search for hospitals and procedures
- FAQ, About Us, Privacy Policy, Terms of Use pages
 
### Authenticated Patients
- Save doctors, procedures, and hospitals to a personal saved selection
- Add notes to saved items
- Create and manage named saved lists with optional location/price data
- Submit help hotline requests (type, phone, notes)
- Upload, rename, and delete files associated with help hotline requests
- View and update profile (name, phone, picture, insurance info, password)
- Two-factor authentication (when enabled)
- Forced password change on expiry
 
### Agents
- View and manage assigned help hotline tickets
- Update ticket status and priority
 
### Administrators
- Full user management: list, create, edit, delete, activate/deactivate
- Role and permission management (Laratrust RBAC)
- Full help hotline management: view all, search, assign to agents, update status
- View agent listing
 
---
 
## Environment Variables
 
| Variable | Required | Description |
|----------|----------|-------------|
| `APP_URL` | Yes | Base URL of this web app |
| `APP_KEY` | Yes | Laravel app key |
| `DB_HOST` | Yes | Frontend MySQL host |
| `DB_DATABASE` | Yes | Frontend database name |
| `DB_USERNAME` | Yes | MySQL username |
| `DB_PASSWORD` | Yes | MySQL password |
| `BACKEND_URL` | Yes | Base URL of the `pt_backend` API (no trailing slash) |
| `SEARCH_URL` | Yes | Base URL of the Elasticsearch search microservice |
| `SESSION_DRIVER` | Yes | Set to `database` |
| `SESSION_SECURE_COOKIE` | Prod | `true` for HTTPS environments |
| `TWO_FACTOR_AUTH` | Yes | `true` to enable 2FA on login |
| `PASSWORD_EXPIRY_DAYS` | Yes | Number of days before password expiry is enforced |
| `DB_SECRETMANAGER_SECRETID` | Prod | AWS Secrets Manager key for DB credentials |
| `MAIL_SECRETMANAGER_SECRETID` | Prod | AWS Secrets Manager key for mail credentials |
| `AWS_DEFAULT_REGION` | Prod | AWS region (e.g. `us-west-2`) |
| `API_ACCESS_TOKEN` | Optional | Sent as `access-token` header in `Procedure::exist()` only |
 
---
 
## Local Setup
 
### Prerequisites
 
- PHP >= 7.3
- Composer
- MySQL (for frontend DB: users, sessions, help hotline, saved data)
- `BACKEND_URL` pointing to a running `pt_backend` instance
- `SEARCH_URL` pointing to the search microservice
 
### Steps
 
```bash
# 1. Clone the repo
git clone <repo-url> pt_frontend
cd pt_frontend
 
# 2. Install PHP dependencies
composer install
 
# 3. Configure environment
cp env.docker .env
# Edit .env — set DB_*, BACKEND_URL, SEARCH_URL, APP_URL
 
# 4. Generate app key
php artisan key:generate
 
# 5. Run migrations and seed roles
php artisan migrate:fresh --seed
# Seeds: administrator, agent, patient roles (no users created)
 
# 6. Start the server
php artisan serve --port=8000
```
 
Visit: `http://localhost:8000`
 
---
 
## Docker
 
```bash
# Build image
docker build -t pt_frontend .
 
# Run container
docker run -p 8000:80 \
  -e APP_ENV=local \
  -e DB_HOST=host.docker.internal \
  -e DB_DATABASE=pt_frontend \
  -e DB_USERNAME=root \
  -e DB_PASSWORD=secret \
  -e BACKEND_URL=http://pt_backend:8001 \
  -e SEARCH_URL=http://search-service \
  -e DEPLOY_MODE=migrate \
  pt_frontend
```
 
`run.sh` behavior based on `DEPLOY_MODE`:
- `bootstrap` → runs `php artisan migrate:fresh --seed` (full reset + seed)
- `migrate` → runs `php artisan migrate` only
 
---
 
## Admin Bootstrap (Local)
 
No default admin user is created by the seeder. Use the init endpoints to create the first admin:
 
```bash
# Step 1: Create app config
GET http://localhost:8000/admin/config.app
 
# Step 2: Register admin user
POST http://localhost:8000/registerAdminUser
```
 
These routes are defined in `routes/admin.php` via `InitController` and are intended for local/initial setup only.
 
---
 
## Asset Pipeline
 
Frontend assets are a mix of:
 
- **Pre-built static assets** checked into `public/html/assets/` (Bootstrap 4, jQuery, DataTables, custom CSS/JS bundles) — no rebuild required for most development.
- **Page-specific scripts** in `public/js/` (`procedure.js`, `doctor.js`, `hospital.js`, `medication.js`) — also pre-built.
- **Laravel Mix** (`laravel-mix ^6.0.6`) — configured for Sass compilation if asset rebuilding is needed.
 
To rebuild assets (optional):
 
```bash
npm install
npm run dev    # development build
npm run prod   # production build
```
