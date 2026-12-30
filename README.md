# Computer and Mobile Repair Shop Management System (RSMS)

A full-stack PHP 8.2 web application for managing computer and mobile device repairs, clients, service catalogs, repair billing, and customer inquiries, powered by **Cloudflare D1 (SQLite)** over HTTPS and containerized for **Render (Docker)**.

## Features

- **Public Portal**
  - Shop overview, About Us, and Contact Us inquiry submission (`message_list`)
  - Live Service Catalog (`service_list`) with pricing
  - Repair Status Tracker (`/?page=check_status` & `/?page=view_status&code=...`) showing assigned services, materials, total payable amount, payment status, and repair progress
- **Admin & Staff Panel (`/admin`)**
  - Role-based authentication (`Administrator` and `Staff`) with bcrypt password hashing and hardened session cookies
  - Dashboard with live repair status counts, client totals, and active services
  - Repair Management: create/edit/delete repair orders with auto-generated tracking codes (`RSMS-YYYYMMXXXX`), dynamic service & material line items, server-side total calculation, payment status (`Unpaid` / `Paid`), and repair workflow (`Pending`, `Approved`, `In-Progress`, `Checking`, `Done`, `Cancelled`)
  - Client Management: add, update, and soft-delete clients
  - Inquiry Management: view customer messages (auto-marks as read) and delete messages
  - Maintenance (Administrator only): manage Service List, Admin/Staff Users, and System Settings (site title, contact details, Welcome/About HTML content, logo & cover uploads)
- **Health Check**: `GET /health.php` pings Cloudflare D1 and returns `{"status":"ok","database":"connected"}` (HTTP 200).

## Tech Stack

- **Backend**: PHP 8.2 (Apache), custom `D1Client` over Cloudflare D1 REST API (`/query` + atomic `batch()`)
- **Database**: Cloudflare D1 (SQLite)
- **Frontend**: AdminLTE 3, Bootstrap 4, jQuery, FontAwesome, DataTables, Select2, SweetAlert2, Summernote
- **Deployment**: Docker (`php:8.2-apache`) on Render

## Project Structure

```text
.
├── admin/                  # Admin panel pages and auth guard
├── classes/                # DBConnection, SystemSettings, Login, Master, Users
├── dist/                   # Theme CSS/JS and default assets
├── inc/                    # Public header, navbar, footer
├── includes/
│   ├── env.php             # .env loader (supports CF_* and CLOUDFLARE_*)
│   ├── D1Client.php        # Cloudflare D1 REST client (cURL + TLS stream fallback)
│   └── security.php        # Session cookies, escaping, RBAC, allowlist & upload validation
├── plugins/                # Local frontend vendor libraries
├── uploads/                # Uploaded & default logo, cover, and user avatars
├── health.php              # Live D1 health check endpoint
├── schema.sql              # SQLite schema & seed data for Cloudflare D1
├── Dockerfile              # PHP 8.2 Apache container for Render
├── render.yaml             # Render Docker service blueprint
├── .htaccess               # Security headers & access restrictions
└── .env.example            # Environment variable template
```

## Local Setup

1. Copy `.env.example` to `.env` and fill in your Cloudflare D1 credentials:
   ```dotenv
   CF_ACCOUNT_ID=your_cloudflare_account_id
   CF_API_TOKEN=your_cloudflare_api_token
   CF_D1_DATABASE_ID=your_cloudflare_d1_database_id
   APP_ENV=development
   ```
2. Apply `schema.sql` to your Cloudflare D1 database (via Wrangler CLI or Cloudflare D1 REST API):
   ```bash
   npx wrangler d1 execute <your-database-name> --remote --file=./schema.sql
   ```
3. Start a local PHP server:
   ```bash
   php -S 127.0.0.1:8000
   ```
4. Open `http://127.0.0.1:8000` (public site), `http://127.0.0.1:8000/health.php`, or `http://127.0.0.1:8000/admin`.

## Default Seeded Accounts

| Role | Username | Password |
| :--- | :--- | :--- |
| Administrator | `admin` | `admin123` |
| Staff | `cblake` | `staff123` |

> **Security Note:** Change default passwords immediately after your first production login via **My Account** or **Admin User List**.

## Render (Docker) Deployment

1. Push this repository to GitHub (`main` branch).
2. In Render Dashboard, create a **New Web Service** connected to your GitHub repo (or deploy via `render.yaml` Blueprint).
3. Select **Runtime: Docker** and **Health Check Path: `/health.php`**.
4. Under **Environment**, add your Cloudflare D1 variables (`CF_ACCOUNT_ID`, `CF_API_TOKEN`, `CF_D1_DATABASE_ID`, `APP_ENV=production`).
5. Deploy and verify `/health.php` returns `{"status":"ok","database":"connected"}`.
