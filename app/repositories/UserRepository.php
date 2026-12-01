<?php
/** All SQL that touches the `users` table. */
final class UserRepository
{
    public static function findByEmail($email)
    {
        return Database::one('SELECT * FROM users WHERE email = ?', [$email]);
    }

    public static function findById($id)
    {
        return Database::one(
            'SELECT ID, username, email, user_avatar, `Date` FROM users WHERE ID = ?',
            [(int) $id]
        );
    }

    /** Public list for the search page (no e-mail, no password hash). */
    public static function all()
    {
        return Database::all('SELECT ID, username, user_avatar FROM users ORDER BY username');
    }

    /** @return int new user id */
    public static function create($username, $email, $passwordHash, $avatarFile)
    {
        return Database::insert(
            'INSERT INTO users (username, email, PWD, user_avatar) VALUES (?, ?, ?, ?)',
            [$username, $email, $passwordHash, (string) $avatarFile]
        );
    }
}
