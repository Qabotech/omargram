<?php
/**
 * The ONE place that talks to MySQL.
 *
 *   Database::all('SELECT * FROM posts WHERE user_id = ?', [5]);   // list of rows
 *   Database::one('SELECT * FROM users WHERE ID = ?', [5]);        // one row or null
 *   Database::value('SELECT COUNT(*) FROM posts');                 // first column of first row
 *   Database::execute('UPDATE ...', [...]);                        // affected rows
 *   Database::insert('INSERT ...', [...]);                         // new auto-increment id
 *   Database::transaction(function () { ... });                    // all-or-nothing
 *
 * Always pass user input as parameters (the "?" placeholders) - never glue it into the SQL string.
 */
final class Database
{
    /** @var PDO|null */
    private static $pdo = null;

    public static function pdo()
    {
        if (self::$pdo !== null) {
            return self::$pdo;
        }

        $db = (array) app_config('db', []);
        if (empty($db['name']) || empty($db['user'])) {
            fail(
                'Datenbank ist nicht konfiguriert.',
                'Copy config/config.example.php to config/config.local.php and enter your database credentials.'
            );
        }

        $dsn = sprintf(
            'mysql:host=%s;port=%d;dbname=%s;charset=%s',
            isset($db['host']) ? $db['host'] : 'localhost',
            isset($db['port']) ? (int) $db['port'] : 3306,
            $db['name'],
            isset($db['charset']) ? $db['charset'] : 'utf8mb4'
        );

        try {
            self::$pdo = new PDO($dsn, $db['user'], isset($db['pass']) ? $db['pass'] : '', [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ]);
        } catch (PDOException $e) {
            error_log('Omargram DB connection failed: ' . $e->getMessage());
            fail('Datenbankverbindung fehlgeschlagen.', $e->getMessage());
        }

        return self::$pdo;
    }

    public static function all($sql, array $params = [])
    {
        return self::run($sql, $params)->fetchAll();
    }

    public static function one($sql, array $params = [])
    {
        $row = self::run($sql, $params)->fetch();
        return $row === false ? null : $row;
    }

    public static function value($sql, array $params = [])
    {
        $value = self::run($sql, $params)->fetchColumn();
        return $value === false ? null : $value;
    }

    public static function execute($sql, array $params = [])
    {
        return self::run($sql, $params)->rowCount();
    }

    public static function insert($sql, array $params = [])
    {
        self::run($sql, $params);
        return (int) self::pdo()->lastInsertId();
    }

    public static function transaction(callable $callback)
    {
        $pdo = self::pdo();
        $pdo->beginTransaction();
        try {
            $result = $callback();
            $pdo->commit();
            return $result;
        } catch (Throwable $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            throw $e;
        }
    }

    /** Prepare + bind (with proper types) + execute. */
    private static function run($sql, array $params)
    {
        try {
            $stmt = self::pdo()->prepare($sql);
            foreach (array_values($params) as $i => $value) {
                if (is_int($value)) {
                    $type = PDO::PARAM_INT;
                } elseif (is_bool($value)) {
                    $type = PDO::PARAM_BOOL;
                } elseif ($value === null) {
                    $type = PDO::PARAM_NULL;
                } else {
                    $type = PDO::PARAM_STR;
                }
                $stmt->bindValue($i + 1, $value, $type);
            }
            $stmt->execute();
            return $stmt;
        } catch (PDOException $e) {
            error_log('Omargram SQL error: ' . $e->getMessage() . ' | ' . $sql);
            if (self::pdo()->inTransaction()) {
                throw $e;
            }
            fail('Datenbankfehler.', $e->getMessage() . "\n\n" . $sql);
        }
    }
}
