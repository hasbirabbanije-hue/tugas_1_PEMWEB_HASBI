<?php
$dbHost = 'localhost';
$dbUser = 'root';
$dbPass = '';
$dbName = 'tugas_1';
$dbPort = 3306;

$mysqli = new mysqli($dbHost, $dbUser, $dbPass, '', $dbPort);
if ($mysqli->connect_errno) {
    die('Koneksi database gagal: ' . $mysqli->connect_error);
}

$mysqli->query("CREATE DATABASE IF NOT EXISTS `$dbName` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
$mysqli->select_db($dbName);
$mysqli->set_charset('utf8mb4');

function dbQuery(string $sql, string $types = '', mixed ...$params)
{
    global $mysqli;
    $stmt = $mysqli->prepare($sql);
    if (!$stmt) {
        die('Query gagal: ' . $mysqli->error);
    }
    if ($types !== '') {
        $stmt->bind_param($types, ...$params);
    }
    if (!$stmt->execute()) {
        die('Eksekusi query gagal: ' . $stmt->error);
    }
    return $stmt;
}

function dbFetchAll(string $sql, string $types = '', mixed ...$params): array
{
    $stmt = dbQuery($sql, $types, ...$params);
    $result = $stmt->get_result();
    return $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
}

function dbFetchOne(string $sql, string $types = '', mixed ...$params): ?array
{
    $rows = dbFetchAll($sql, $types, ...$params);
    return $rows[0] ?? null;
}

function dbExecute(string $sql, string $types = '', mixed ...$params): int
{
    $stmt = dbQuery($sql, $types, ...$params);
    return $stmt->affected_rows;
}

function dbInitSchema(): void
{
    dbQuery("CREATE TABLE IF NOT EXISTS levels (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(100) NOT NULL
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

    dbQuery("CREATE TABLE IF NOT EXISTS studies (
        id INT AUTO_INCREMENT PRIMARY KEY,
        nama VARCHAR(255) NOT NULL,
        idlevel INT NOT NULL,
        keterangan TEXT NULL,
        tahun_lulus VARCHAR(50) NULL,
        foto_sekolah VARCHAR(255) NULL,
        FOREIGN KEY (idlevel) REFERENCES levels(id) ON DELETE CASCADE
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

    $existingLevels = dbFetchOne('SELECT id FROM levels LIMIT 1');
    if (!$existingLevels) {
        dbExecute('INSERT INTO levels (name) VALUES (?)', 's', 'TK');
        dbExecute('INSERT INTO levels (name) VALUES (?)', 's', 'SD');
        dbExecute('INSERT INTO levels (name) VALUES (?)', 's', 'SMP');
    }
}

dbInitSchema();
