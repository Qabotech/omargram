# Omargram
**Omargram** ist ein einfacher **Instagram-Klon**, den ich mithilfe von **PHP** für das Backend und **JS-jQuery/CSS** für das Frontend erstellt habe.

**Projektjahr: 2022**
<br>
**Schülername: Alowla Omar**
<br>
**Klasse: Fia10**

---

## Project structure

```
omargram/
├── index.php            Home: stories + feed
├── sys/                 Login / registration (index.php, login.php, signIn.php)
├── post/                Create post / story (index.php = form, post.php = handler)
├── search/  showpost/  showuser/  userprofile/  logout/   one folder per page (URLs unchanged)
├── actions/             AJAX / form handlers (like.php, comment.php)
│
├── app/                 PRIVATE PHP code (blocked from the web by .htaccess)
│   ├── bootstrap.php    include this first on every page
│   ├── Database.php     the ONE place that talks to MySQL (PDO + prepared statements)
│   ├── repositories/    all SQL, one class per table (Users, Posts, Stories, Comments)
│   ├── Auth.php         session login
│   ├── Uploads.php      safe image uploads
│   ├── helpers.php      e(), url(), asset(), media_url(), redirect() ...
│   └── views/           shared HTML: head, nav, footer, post_card
│
├── config/              config.example.php  ->  copy to config.local.php (git-ignored)
├── database/schema.sql  import this into MySQL
├── assets/              css/, js/, img/
└── uploads/             avatars/, posts/, stories/  (user images)
```

Doing database work now means: add a method to the matching file in `app/repositories/`,
call it from the page. Pages contain no SQL.

## Setup on Hostinger

1. **Create the database** - hPanel -> Websites -> *your site* -> Databases -> Management.
   Create a database and a user; note the name, user and password
   (Hostinger prefixes them, e.g. `u123456789_omargram`).
2. **Import the tables** - click *Enter phpMyAdmin* next to that database,
   select the database in the left tree, tab **Import** -> choose `database/schema.sql` -> **Import**.
   (The file has no `CREATE DATABASE`, which shared hosting does not allow. It is safe to
   import twice: it uses `CREATE TABLE IF NOT EXISTS` and never deletes data.)
3. **Upload the project** into `public_html/` (File Manager, FTP or the Git integration).
4. **Add your credentials** - copy `config/config.example.php` to `config/config.local.php`
   and fill in database name, user and password (host stays `localhost`).
   `config.local.php` is git-ignored, so the password never goes to GitHub.
5. Open the site -> register an account -> log in.

Requirements: PHP 7.4+ with PDO MySQL (default on Hostinger), MySQL 5.7+ / MariaDB 10.3+.

## Local development

Same steps, with your local MySQL. Alternatively use environment variables instead of
`config.local.php`: `OMARGRAM_DB_HOST`, `OMARGRAM_DB_NAME`, `OMARGRAM_DB_USER`, `OMARGRAM_DB_PASS`.
Run with `php -S localhost:8000` from the project folder.
