# Replace the Forgejo/Docker starter

This is a different deployment architecture. Do not merge it on top of the old Docker starter without removing obsolete files.

Remove these old files/folders from the GitHub repository when replacing the starter:

- `Dockerfile`
- `compose.yaml`
- `.dockerignore`
- `.env.example`
- `config/app.ini`
- `scripts/backup.sh`
- The old `.github/workflows/validate.yml`

Then copy the contents of this InfinityFree edition into the repository root and commit them to `main`.

Keep `config/database.php` out of Git. It contains live database credentials and is excluded by `.gitignore`. Use `config/database.php.example` as the template on your local machine and on the hosting account.

The new site is a PHP/MySQL project directory and collaboration portal. It does not run Forgejo and does not provide Git repository storage. The connected GitHub/Codeberg repository remains the actual code host.
