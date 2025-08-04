# KATAR 06 Website

Organization management website for Karang Taruna RW 06, built with PHP & MySQL.

## Features
- User management (admin & member)
- Event and meeting attendance management
- Fund and donation management
- Photo gallery
- Messaging & feedback system
- Admin panel for CRUD operations
- Document export (phptodocx)
- Image upload (richtexteditor)

## Folder Structure
- `admin/` : Admin panel & backend
- `css/`, `js/`, `fonts/`, `image/`, `foto/` : Frontend assets
- `db_connect.php` : Database connection
- `function.php` : Main functions
- `index.php`, `profile.php`, `crew.php`, `gallery.php`, etc : Main pages

## Installation
1. Clone/copy the source code to your web server (XAMPP/LAMP).
2. Import the MySQL database according to the required table structure.
3. Edit `db_connect.php` for your database configuration.
4. Open in your browser: `http://localhost/katar06/`

## Requirements
- PHP 5.x/7.x (uses legacy mysql extension)
- MySQL
- Web server (Apache/Nginx)