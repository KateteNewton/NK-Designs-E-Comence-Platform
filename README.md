# NK Designs E-Commerce Platform

**Business:** NK Designs (Lusaka, Zambia)  
**Currency:** Zambian Kwacha (ZMW / `K`)  
**Payment Gateway:** Lenco (Phase 9)  
**Stack:** PHP 8.x, MySQL, MySQLi, HTML5, CSS3 (Tailwind CSS), JavaScript  

## Current Development Status

- **Phase 1 (Planning & Requirements):** Scope, roles, product/service catalogue, PC customisation rules, Lenco & quotation workflows defined.
- **Phase 2 (UI/UX Design & Prototyping):** Homepage prototype & design system (`index.html`, brand logos in `images/`) completed as the visual reference.
- **Phase 3 (Development Environment & Project Setup):** **Completed** — PHP project folder structure, MySQLi database connector, environment config, security rules, reusable `header.php` / `navbar.php` / `footer.php` matching `index.html`, and storefront/admin/API stubs.
- **Next Phase:** **Phase 4 (Database Design and Backend Foundation)** — full relational schema, admin auth, and backend CRUD operations.

## XAMPP Local Setup

1. Start **Apache** and **MySQL** in the **XAMPP Control Panel**.
2. Import `database/nk_designs.sql` in **phpMyAdmin** (`http://localhost/phpmyadmin`) to create the `nk_designs` database and `site_settings` table.
3. Copy `config/.env.example` to `config/.env` and fill in your local/business values (`WHATSAPP_NUMBER`, `BUSINESS_EMAIL`, etc.).
4. Serve the project either by:
   - Pointing an Apache virtual host / `htdocs` junction to this folder (e.g., `http://localhost/nk-designs/`), **or**
   - Running PHP's built-in server from this folder:
     ```powershell
     C:\xampp\php\php.exe -S 127.0.0.1:8000
     ```
5. Verify connectivity:
   - Storefront: `index.php`
   - Health JSON: `api/health.php`
   - Admin Diagnostics: `admin/dashboard.php`
