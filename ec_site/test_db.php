<?php
try {
    // 例：データベース名やユーザー名、パスワードは自分の環境に合わせてね
    $pdo = new PDO('mysql:host=localhost;dbname=test_db;charset=utf8', 'root', '');
    echo "DB接続成功！";
} catch (PDOException $e) {
    echo "DB接続失敗: " . $e->getMessage();
}
?>