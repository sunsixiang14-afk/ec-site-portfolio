<?php
session_start();

if (isset($_SESSION['user_id'])){
    if($_SESSION['user_id'] === "1"){
        header('Location: controller/admin.php');
    }else{
        header('Location: controller/product.php');
    }
    exit();
}

//modelファイルの読み込み
require_once 'model/login_model.php';

$db = connectdb();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $checker = server_check($db);

    if($checker === 'admin'){
        header('Location: controller/admin.php');
        exit;
    } elseif($checker === 'user'){
        header('Location: controller/product.php');
        exit;
    } elseif($checker !== ''){
        $err_message = $checker;
    }
}

//こちらはログインページ（コントローラ）
require_once 'view/header.php';

// Viewファイル読み込み
include_once 'view/login_view.php';
