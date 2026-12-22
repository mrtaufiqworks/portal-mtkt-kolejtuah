# Kolej Tuah Portal

College portal with a custom content management system.

> **Demo version.** All people, organisations' records and accounts in this repository are fictional. Production keys, uploads and logs are not included. The interface is mainly in Bahasa Melayu.

## Overview

A public website for a residential college council, covering programmes, news, a gallery, a directory and FAQs. All content is managed through an admin panel, and the site collects no personal data from residents.

## Features

- Responsive public pages with search and detail pages
- Admin panel to add, edit, publish and delete content
- Draft and publish workflow, image uploads and site settings
- Login attempt limits, CSRF protection and protected folders
- Command-line tools for creating admins and checking the installation

## Tech stack

| Layer | Technology |
|---|---|
| Backend | PHP 8, no framework |
| Database | MySQL 8 / MariaDB 10.4+ |
| Frontend | HTML, CSS, JavaScript, SVG |

## Project structure

```
kolejtuah.site/
  admin/      admin panel
  assets/     CSS, JavaScript and images
  database/   schema and demo content
  includes/   configuration, database, authentication
  tools/      command-line tools
```

## Run locally (Windows + XAMPP)

The setup scripts use fixed local paths, so clone into this exact folder:

```bash
git clone <repository-url> C:\xampp\htdocs\zz_kolejtuah
```

1. Start **Apache** and **MySQL** in the XAMPP Control Panel.
2. Run `zz_setup.bat`. It creates the `zz_kolejtuah` database, demo content and an admin account.
3. Open <http://localhost/zz_kolejtuah/kolejtuah.site/>. The admin login is at `/admin/login.php`.

## Demo accounts

These work only on your local copy.

| Role | Login | Password |
|---|---|---|
| Admin | `admin_demo` | `Demo-Kolej-2027!` |

## Author

Muhammad Taufiq bin Rosdan
