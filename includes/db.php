<?php
// Koneksi MySQL (mysqli) + helper prepared statement.
// Semua query memakai prepared statement supaya aman dari SQL injection.

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

function db() {
    static $conn = null;
    if ($conn === null) {
        try {
            $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
            $conn->set_charset('utf8mb4');
        } catch (mysqli_sql_exception $ex) {
            http_response_code(500);
            exit('<h1>Koneksi database gagal</h1><p>Pastikan MySQL sudah menyala, file '
                . '<code>database/princess_world.sql</code> sudah di-import, dan isi '
                . '<code>config/config.php</code> sudah benar.</p>');
        }
    }
    return $conn;
}

function db_query($sql, $types = '', array $params = []) {
    $stmt = db()->prepare($sql);
    if ($types !== '') {
        $stmt->bind_param($types, ...$params);
    }
    $stmt->execute();
    return $stmt;
}

function db_all($sql, $types = '', array $params = []) {
    return db_query($sql, $types, $params)->get_result()->fetch_all(MYSQLI_ASSOC);
}

function db_one($sql, $types = '', array $params = []) {
    $row = db_query($sql, $types, $params)->get_result()->fetch_assoc();
    return $row ?: null;
}

function db_exec($sql, $types = '', array $params = []) {
    return db_query($sql, $types, $params)->affected_rows;
}

function db_last_id() {
    return db()->insert_id;
}
