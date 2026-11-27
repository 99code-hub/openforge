# OpenForge — InfinityFree Edition

OpenForge is a lightweight, browser-facing open-source project directory and collaboration portal designed for InfinityFree's PHP/MySQL free hosting.

**Target site:** `https://openforge.site.je`  
**Source repository:** `https://github.com/99code-hub/openforge`

## Important architecture boundary

This edition is **not a Git server** and does not run Forgejo, Docker, Git over SSH, Git smart HTTP, webhooks, background workers, or repository mirrors. InfinityFree's free hosting rules are intended for websites and do not permit file hosting/sharing or application-server workloads.

OpenForge stores only website/community records in MySQL: user profiles, project listings, stars, project issues and comments. Git repositories, code, branches, commits, clone/push/pull and repository permissions stay on GitHub or Codeberg. A project listing links to its external repository.

## Features in this first edition

- Account registration, sign-in and sign-out
- Password hashing and CSRF protection on forms
- Public project directory with search and provider filter
- Project pages with topics, descriptions and external repository links
- Public, unlisted and private OpenForge listing visibility
- Star projects
- Owner dashboard, project editing and account settings
- Project collaborator roles for OpenForge listing access
- Issue creation, comments and open/closed status
- Member profiles and public project listings
- Responsive desktop/mobile interface

This first release intentionally does not include OAuth token storage, automated repository imports, webhooks, source-code browsing, archive downloads, user file uploads, email verification, or provider-side collaborator management.

## Requirements

- InfinityFree free hosting account
- PHP 8.4 (InfinityFree's free servers currently run PHP 8.4)
- MySQL 8.0 or MariaDB 11.4
- PHP PDO MySQL extension
- A site mapped to `openforge.site.je`

## Deploy to InfinityFree

1. In InfinityFree Client Area, create or select the hosting account that will serve `openforge.site.je`.
2. Add/claim `openforge.site.je` as the free `site.je` subdomain if you have not already done so. Link it to the account's `htdocs` directory.
3. In Control Panel → MySQL Databases, create a database and note its **MySQL hostname, database name, username and password**. The hostname is not necessarily `localhost`.
4. On your computer, copy `config/database.php.example` to `config/database.php`.
5. Edit `config/database.php` with the credentials from step 3. Set `app_url` to `https://openforge.site.je`.
6. Upload the contents of this project directory into `htdocs`. Upload the files/folders themselves; do not leave everything nested inside an extra `openforge-infinityfree` folder.
7. Visit `https://openforge.site.je/install.php` in a normal browser and create the first administrator account.
8. After successful installation, visit the homepage and create a test member account and project listing.
9. Delete `install.php` from `htdocs` after installation. Keep `config/.htaccess` and the root `.htaccess` in place.
10. Confirm the browser shows a valid HTTPS certificate before inviting other users.

### Database configuration example

```php
return [
    'host' => 'sqlXXX.infinityfree.com',
    'database' => 'if0_XXXXXXXX_openforge',
    'username' => 'if0_XXXXXXXX',
    'password' => 'YOUR_DATABASE_PASSWORD',
    'charset' => 'utf8mb4',
    'app_url' => 'https://openforge.site.je',
    'app_name' => 'OpenForge',
];
```

Never commit your real `config/database.php` file or share your database password.

## Using OpenForge

1. Create a GitHub or Codeberg repository first.
2. Register for an OpenForge account.
3. Choose **List a project** and paste the repository's HTTPS URL.
4. Use the OpenForge page to describe the project, share its goals, collect stars and track community issues.
5. Use GitHub or Codeberg for code, repository permissions, pull/merge requests, commits, releases and Git transport.

OpenForge's `private` visibility protects the OpenForge listing only. It does not change the privacy of the linked repository. Set repository access separately at GitHub/Codeberg.

## Security and operational notes

- Use a unique database password and a strong administrator password.
- Keep `config/database.php` private. The `config/.htaccess` rule denies direct web access to the config folder on Apache servers.
- Delete `install.php` after the setup process.
- Take periodic exports of the MySQL database using phpMyAdmin. InfinityFree states that hosting account contents are not guaranteed to be backed up.
- Free shared hosting is not a production-grade guarantee for uptime, performance or data retention. Keep an independent database backup.
- The first release avoids external API requests, inbound webhooks, scheduled jobs and AJAX API endpoints to remain compatible with ordinary browser-facing PHP hosting.

## Local testing

With PHP and MySQL installed, create a local database, copy `config/database.php.example` to `config/database.php`, update credentials, then run:

```bash
php -S 127.0.0.1:8000
```

Open `http://127.0.0.1:8000/install.php`.

## License

MIT. See `LICENSE`.
