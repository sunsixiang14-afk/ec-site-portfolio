<?php
// データベース接続用の定数
define('DB_HOST', 'localhost');
define('DB_NAME', 'test_db');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_CHARSET', 'utf8mb4');

// DB接続関数（定数を使用して接続）
function connectdb() {
    try {
        $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=' . DB_CHARSET;
        $db = new PDO($dsn, DB_USER, DB_PASS);
        return $db;
    } catch (PDOException $e) {
        error_log($e->getMessage()); // ログに書く
        echo 'システムエラーが発生しました。'; // ユーザーには一般的なメッセージ
        exit();
    }
}

