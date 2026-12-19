<?php

declare(strict_types=1);

namespace App;

class DB
{
    #Cached
    private static ?\PDO $pdo = null;

    public static function run(array $options = []): \PDO
    {
        #Lazy loading
        if (self::$pdo !== null) {
            return self::$pdo;
        }

        $dsn = sprintf(
            '%s:host=%s;port=%s;dbname=%s;charset=%s',
            $_ENV['DATABASE_DRIVER'],
            $_ENV['HOST'],
            $_ENV['PORT'],
            $_ENV['MYSQL_DATABASE'],
            $_ENV['CHARSET']
        );

        $defaultOptions = [
            \PDO::ATTR_ERRMODE            => \PDO::ERRMODE_EXCEPTION, // Throws a \PDOException on database errors instead of failing silently or emitting warnings.
            \PDO::ATTR_DEFAULT_FETCH_MODE => \PDO::FETCH_ASSOC,       // Returns rows as associative arrays indexed by column name (without duplicate numeric keys).
            \PDO::ATTR_STRINGIFY_FETCHES  => false,                  // Preserves native PHP types (like int and float) from the database instead of converting everything to strings.
            \PDO::ATTR_EMULATE_PREPARES   => false,                  // Database prepares the SQL query first and receives the bound values separately afterward.
        ];

        $mergedOptions = $options + $defaultOptions;

        try {
            self::$pdo = new \PDO(
                dsn: $dsn,
                username: $_ENV['DB_USER_NAME'],
                password: $_ENV['MYSQL_ROOT_PASSWORD'],
                options: $mergedOptions
            );
        } catch (\PDOException $e) {
            throw new \RuntimeException(
                message: 'Database connection failed: ' . $e->getMessage(),
                previous: $e // Preserves the original PDOException, code, and stack trace
            );
        }
        return self::$pdo;
    }
}
