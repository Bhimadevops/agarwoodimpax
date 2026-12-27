<?php
/**
 * Database schema (portable between MySQL and SQLite).
 */

function schema_statements(string $driver): array
{
    $pk = $driver === 'sqlite' ? 'INTEGER PRIMARY KEY AUTOINCREMENT' : 'INT AUTO_INCREMENT PRIMARY KEY';
    $eng = $driver === 'sqlite' ? '' : ' ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci';

    return [
        "CREATE TABLE IF NOT EXISTS settings (
            k VARCHAR(100) NOT NULL PRIMARY KEY,
            v TEXT
        )$eng",
        "CREATE TABLE IF NOT EXISTS users (
            id $pk,
            username VARCHAR(60) NOT NULL UNIQUE,
            email VARCHAR(190) NOT NULL,
            pass_hash VARCHAR(255) NOT NULL,
            last_login DATETIME NULL,
            created_at DATETIME NOT NULL
        )$eng",
        "CREATE TABLE IF NOT EXISTS team (
            id $pk,
            name VARCHAR(190) NOT NULL,
            designation VARCHAR(190) NOT NULL,
            bio TEXT,
            photo VARCHAR(255),
            sort_order INT NOT NULL DEFAULT 0,
            active TINYINT NOT NULL DEFAULT 1,
            created_at DATETIME NOT NULL
        )$eng",
        "CREATE TABLE IF NOT EXISTS products (
            id $pk,
            title VARCHAR(190) NOT NULL,
            description TEXT,
            bullets TEXT,
            note VARCHAR(255),
            image VARCHAR(255),
            sort_order INT NOT NULL DEFAULT 0,
            active TINYINT NOT NULL DEFAULT 1,
            created_at DATETIME NOT NULL
        )$eng",
        "CREATE TABLE IF NOT EXISTS origins (
            id $pk,
            name VARCHAR(100) NOT NULL,
            description VARCHAR(255),
            sort_order INT NOT NULL DEFAULT 0,
            active TINYINT NOT NULL DEFAULT 1,
            created_at DATETIME NOT NULL
        )$eng",
        "CREATE TABLE IF NOT EXISTS credentials (
            id $pk,
            issuer VARCHAR(190) NOT NULL,
            title VARCHAR(190) NOT NULL,
            grp VARCHAR(10) NOT NULL DEFAULT 'in',
            details TEXT,
            sort_order INT NOT NULL DEFAULT 0,
            active TINYINT NOT NULL DEFAULT 1,
            created_at DATETIME NOT NULL
        )$eng",
        "CREATE TABLE IF NOT EXISTS gallery (
            id $pk,
            title VARCHAR(190) NOT NULL,
            caption TEXT,
            category VARCHAR(40) NOT NULL DEFAULT 'Forest',
            image VARCHAR(255),
            sort_order INT NOT NULL DEFAULT 0,
            active TINYINT NOT NULL DEFAULT 1,
            created_at DATETIME NOT NULL
        )$eng",
        "CREATE TABLE IF NOT EXISTS enquiries (
            id $pk,
            name VARCHAR(190) NOT NULL,
            email VARCHAR(190) NOT NULL,
            company VARCHAR(190),
            country VARCHAR(120),
            interest VARCHAR(190),
            message TEXT,
            status VARCHAR(20) NOT NULL DEFAULT 'new',
            ip VARCHAR(64),
            created_at DATETIME NOT NULL
        )$eng",
        "CREATE TABLE IF NOT EXISTS login_attempts (
            id $pk,
            ip VARCHAR(64) NOT NULL,
            username VARCHAR(60),
            created_at DATETIME NOT NULL
        )$eng",
    ];
}

function create_schema(PDO $pdo, string $driver): void
{
    foreach (schema_statements($driver) as $sql) {
        $pdo->exec($sql);
    }
}

/** Fill the gallery table with the built-in photos. */
function seed_gallery(PDO $pdo): void
{
    $d = require __DIR__ . '/defaults.php';
    $n = now();
    $i = 0;
    $st = $pdo->prepare('INSERT INTO gallery (title, caption, category, image, sort_order, active, created_at) VALUES (?,?,?,?,?,1,?)');
    foreach ($d['gallery'] as $r) {
        $st->execute([$r[0], $r[1], $r[2], $r[3], (++$i) * 10, $n]);
    }
}

/** Fill the tables with the content currently shown on the website. */
function seed_content(PDO $pdo): void
{
    $d = require __DIR__ . '/defaults.php';
    $n = now();

    $st = $pdo->prepare('INSERT INTO settings (k, v) VALUES (?, ?)');
    foreach ($d['settings'] as $k => $v) {
        $st->execute([$k, $v]);
    }

    $i = 0;
    $st = $pdo->prepare('INSERT INTO team (name, designation, bio, photo, sort_order, active, created_at) VALUES (?,?,?,?,?,1,?)');
    foreach ($d['team'] as $r) {
        $st->execute([$r[0], $r[1], $r[2], $r[3], (++$i) * 10, $n]);
    }

    $i = 0;
    $st = $pdo->prepare('INSERT INTO products (title, description, bullets, note, image, sort_order, active, created_at) VALUES (?,?,?,?,?,?,1,?)');
    foreach ($d['products'] as $r) {
        $st->execute([$r[0], $r[1], $r[2], $r[3], $r[4], (++$i) * 10, $n]);
    }

    $i = 0;
    $st = $pdo->prepare('INSERT INTO origins (name, description, sort_order, active, created_at) VALUES (?,?,?,1,?)');
    foreach ($d['origins'] as $r) {
        $st->execute([$r[0], $r[1], (++$i) * 10, $n]);
    }

    $i = 0;
    $st = $pdo->prepare('INSERT INTO credentials (issuer, title, grp, details, sort_order, active, created_at) VALUES (?,?,?,?,?,1,?)');
    foreach ($d['credentials'] as $r) {
        $st->execute([$r[0], $r[1], $r[2], $r[3], (++$i) * 10, $n]);
    }

    seed_gallery($pdo);
}
