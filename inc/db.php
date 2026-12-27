<?php
/**
 * Tiny PDO wrapper. Works with MySQL/MariaDB (cPanel default) and SQLite.
 */
final class DB
{
    /** @var PDO|null */
    private static $pdo = null;
    /** @var string */
    public static $driver = 'mysql';

    public static function config(): ?array
    {
        static $cfg = false;
        if ($cfg === false) {
            $file = __DIR__ . '/config.php';
            $cfg = is_file($file) ? require $file : null;
        }
        return is_array($cfg) ? $cfg : null;
    }

    public static function installed(): bool
    {
        return self::config() !== null;
    }

    public static function connect(array $c): PDO
    {
        $driver = $c['driver'] ?? 'mysql';
        self::$driver = $driver;
        $opts = [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ];
        if ($driver === 'sqlite') {
            $pdo = new PDO('sqlite:' . $c['sqlite'], null, null, $opts);
            $pdo->exec('PRAGMA foreign_keys = ON');
            return $pdo;
        }
        $dsn = 'mysql:host=' . $c['host'] . ';dbname=' . $c['name'] . ';charset=utf8mb4';
        $opts[PDO::ATTR_EMULATE_PREPARES] = false;
        $pdo = new PDO($dsn, $c['user'], $c['pass'], $opts);
        $pdo->exec("SET NAMES utf8mb4");
        return $pdo;
    }

    public static function pdo(): PDO
    {
        if (self::$pdo === null) {
            $c = self::config();
            if (!$c) {
                throw new RuntimeException('Site is not installed yet.');
            }
            self::$pdo = self::connect($c);
        }
        return self::$pdo;
    }

    public static function all(string $sql, array $p = []): array
    {
        $st = self::pdo()->prepare($sql);
        $st->execute($p);
        return $st->fetchAll();
    }

    public static function one(string $sql, array $p = []): ?array
    {
        $st = self::pdo()->prepare($sql);
        $st->execute($p);
        $r = $st->fetch();
        return $r === false ? null : $r;
    }

    public static function val(string $sql, array $p = [])
    {
        $st = self::pdo()->prepare($sql);
        $st->execute($p);
        $r = $st->fetchColumn();
        return $r === false ? null : $r;
    }

    public static function run(string $sql, array $p = []): int
    {
        $st = self::pdo()->prepare($sql);
        $st->execute($p);
        return $st->rowCount();
    }

    public static function insert(string $table, array $data): int
    {
        $cols = array_keys($data);
        $sql = 'INSERT INTO ' . $table . ' (' . implode(',', $cols) . ') VALUES (' . implode(',', array_fill(0, count($cols), '?')) . ')';
        self::run($sql, array_values($data));
        return (int)self::pdo()->lastInsertId();
    }

    public static function update(string $table, array $data, string $where, array $whereParams = []): int
    {
        $set = [];
        foreach (array_keys($data) as $c) {
            $set[] = $c . ' = ?';
        }
        return self::run(
            'UPDATE ' . $table . ' SET ' . implode(', ', $set) . ' WHERE ' . $where,
            array_merge(array_values($data), $whereParams)
        );
    }
}
