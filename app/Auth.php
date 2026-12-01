<?php
/**
 * Session based login. The password hash is NOT kept in the session.
 */
final class Auth
{
    public static function check()
    {
        return !empty($_SESSION['ID']);
    }

    public static function id()
    {
        return self::check() ? (int) $_SESSION['ID'] : null;
    }

    /** @return array|null ['ID', 'username', 'email', 'user_avatar'] */
    public static function user()
    {
        if (!self::check()) {
            return null;
        }
        return [
            'ID'          => (int) $_SESSION['ID'],
            'username'    => isset($_SESSION['username']) ? $_SESSION['username'] : '',
            'email'       => isset($_SESSION['Email']) ? $_SESSION['Email'] : '',
            'user_avatar' => isset($_SESSION['user_avatar']) ? $_SESSION['user_avatar'] : '',
        ];
    }

    /** Call at the top of every page that needs a logged-in user. */
    public static function requireLogin()
    {
        if (!self::check()) {
            redirect('sys/');
        }
    }

    /** Check credentials; on success start the session and return true. */
    public static function attempt($email, $password)
    {
        $user = UserRepository::findByEmail($email);
        if ($user === null || !password_verify($password, $user['PWD'])) {
            return false;
        }

        session_regenerate_id(true);
        $_SESSION['ID']          = (int) $user['ID'];
        $_SESSION['Email']       = $user['email'];
        $_SESSION['username']    = $user['username'];
        $_SESSION['user_avatar'] = $user['user_avatar'];
        return true;
    }

    public static function logout()
    {
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $p = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000, $p['path'], $p['domain'], $p['secure'], $p['httponly']);
        }
        session_destroy();
    }
}
