# RIO Live Sports Streaming - Backend Admin & API

This is the Laravel-powered backend for the RIO Live Sports Streaming platform. It serves as both a high-performance REST API for the React web and mobile clients, and a full-featured admin dashboard for managing streams, banners, ads, and user data.

## Key Features

- **High-Performance Unified API:** The API serves cached, unified payloads to the React client, including consolidated schedules from external 3rd-party live data providers (like HtayAPI) and locally managed live streams.
- **Advanced Concurrency Management:** Built to handle over 1000+ concurrent viewers per stream. Implements a highly optimized lightweight Heartbeat API that pings every 20 seconds, ensuring database connection pools remain stable under massive load.
- **Admin Dashboard:** A robust server-side rendered blade dashboard for content administrators to easily manage Live Channels, splash screen Ads, slider Banners, and configuration settings.
- **File System Abstraction:** Direct management of uploaded ad and banner media, carefully integrated to seamlessly expose public URLs out of Laravel's secure storage.
- **Automated Deployments:** Built-in bash and expect scripts specifically configured for frictionless deployments from local dev environments to the production Debian server.

## Tech Stack

- **Framework:** Laravel 10 (PHP 8.x)
- **Database:** MySQL
- **Web Server:** Nginx 
- **Caching & Optimization:** Integrated route and config caching for production scaling.
- **Security:** CSRF protection for internal admin tools, and robust API endpoints that handle high load cleanly behind Cloudflare.

## Production Server Setup & Deployment

### 1. Prerequisites
- PHP 8.1+
- Composer
- MySQL 8.x or MariaDB
- Nginx

### 2. Local Installation
Clone the repository:
```bash
git clone https://github.com/PhyoeKo/rio_backend.git
cd rio_backend
```

Install dependencies:
```bash
composer install
```

Configure your environment:
```bash
cp .env.example .env
php artisan key:generate
```
*(Update your `.env` with your local database credentials).*

Run migrations:
```bash
php artisan migrate
```

Link storage (Critical for media uploads):
```bash
php artisan storage:link
```

### 3. Key Server Specifications
The production server for this application (`admin.fibcast.com`) is hosted on a Debian 12 environment with specific Nginx configurations designed to handle concurrent API polling. 

**Nginx Conf Highlights:**
- The Document Root is pointed directly at `/var/www/html/rio_backend/public`.
- Special rules are configured to serve storage symbolic links securely.
- Cross-Origin Resource Sharing (CORS) is enabled to support external frontend domains.

### 4. Handling Stream Connections
The backend has specifically been decoupled from acting as a "CORS proxy" for video streams to drastically reduce bandwidth consumption. Video streams (HLS/M3U8) are requested directly by the client from the streaming media servers (e.g., `stream.fibcast.com`), allowing this Laravel backend to focus purely on API data and connection coordination. 
