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



Requirements: PHP 7.4+ with PDO MySQL (default on Hostinger), MySQL 5.7+ / MariaDB 10.3+.

## Local development

Same steps, with your local MySQL. Alternatively use environment variables instead of
`config.local.php`: `OMARGRAM_DB_HOST`, `OMARGRAM_DB_NAME`, `OMARGRAM_DB_USER`, `OMARGRAM_DB_PASS`.
Run with `php -S localhost:8000` from the project folder.
