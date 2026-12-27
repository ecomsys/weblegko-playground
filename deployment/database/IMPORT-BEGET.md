# Importing Weblegko Playground database on Beget

## Files

- `weblegko-playground-local.sql` — full local dump. Keeps local DDEV URLs (`https://weblegko-playground.ddev.site`). Use for reference or local restore.
- `weblegko-playground-production.sql` — same dump with URLs replaced for `https://ui.weblegko.ru` using WP-CLI `search-replace` (serialized data handled safely).

## Database facts

- Tables: 12 (`wp_*` prefix).
- Pages: 84 (83 published, 1 draft).
- Posts: 2 (1 published, 1 auto-draft).
- Navigation: 1 (`wp_navigation` block).
- Users: 1 (`admin`).
- Collation: `utf8mb4_unicode_520_ci` (MySQL 8 compatible).
- Local DDEV URLs in production dump: 0.
- Production URLs in production dump: 91.

## Import into existing Beget database `webleg_ui`

1. Back up the current `webleg_ui` database first.
2. Upload `weblegko-playground-production.sql` to the server.
3. Import with the MySQL client:

   ```bash
   mysql -u <DB_USER> -p webleg_ui < weblegko-playground-production.sql
   ```

   The dump contains `DROP TABLE IF EXISTS` for all 12 tables, so existing tables with the `wp_` prefix will be replaced.

4. Create `.env` on the server (do not reuse local secrets) with at least:

   ```env
   DB_NAME='webleg_ui'
   DB_USER='<beget_db_user>'
   DB_PASSWORD='<beget_db_password>'
   DB_HOST='localhost'
   WP_ENV='production'
   WP_HOME='https://ui.weblegko.ru'
   WP_SITEURL='https://ui.weblegko.ru/wp'
   ```

   Generate new salts/keys; do not copy values from the local `.env`.

5. After import, verify and optimize:

   ```bash
   wp option get home
   wp option get siteurl
   wp rewrite flush --hard
   wp acorn optimize
   ```

6. Change the `admin` password after the first login.

## Notes

- The production dump already contains the correct production URLs. Do not run another global text replacement on the SQL file.
- Keep both dump files out of Git and do not publish them.
- If you need to re-run URL replacement, use WP-CLI on a database copy, not a plain text replace.
