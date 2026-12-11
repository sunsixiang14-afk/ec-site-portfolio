<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
?>

<?php
session_start();

if (isset($_SESSION['user_id'])) {
    header('Location: product.php');
    exit();
}

//modelファイルの読み込み
require_once '../model/register_model.php';


$db = connectdb();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $validation = server_sent($db);

    if (is_array($validation)) {
        $err_message = $validation;
    } elseif (is_string($validation)) {
        $_SESSION['success_message'] = $validation;
        header('Location: ' . $_SERVER['REQUEST_URI']); 
        exit;
    }
}

// ヘッダー読み込み
require_once '../view/header.php';

// Viewファイル読み込み
include_once '../view/register_view.php';


