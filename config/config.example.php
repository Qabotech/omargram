<?php
/**
 * Copy this file to  config/config.local.php  and fill in your real values.
 * config.local.php is git-ignored, so your password never ends up on GitHub.
 *
 * Hostinger: hPanel -> Websites -> Databases -> Management shows the
 * database name, user name and lets you set the password.
 * On Hostinger shared hosting the host is almost always "localhost".
 */
return [
    'db' => [
        'host'    => 'localhost',
        'port'    => 3306,
        'name'    => 'u123456789_omargram',   // database name (with Hostinger prefix)
        'user'    => 'u123456789_omargram',   // database user (with Hostinger prefix)
        'pass'    => 'CHANGE_ME',
        'charset' => 'utf8mb4',
    ],

    'app' => [
        // true = show detailed error messages (use only while developing)
        'debug'    => false,
        // Leave empty to auto-detect. Set e.g. '/omargram/' if the site lives in a sub-folder
        // and links come out wrong.
        'base_url' => '',
    ],
];
