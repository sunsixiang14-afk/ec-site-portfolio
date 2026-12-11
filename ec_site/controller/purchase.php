<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: ../index.php');
    exit();
}
//modelファイルの読み込み
require_once '../model/purchase_model.php';

$db = connectdb();
$results = valid_cart($db);
$user_id = $_SESSION['user_id'];
if(isset($_POST['result_btn'])){
    check_qty($db, $results);
    header('Location: ' . $_SERVER['PHP_SELF']);
    exit();
}


$total_price = total_calc($db);

$purchase_error = '';
if(isset($_SESSION['purchase_error'])){
    $purchase_error = $_SESSION['purchase_error'];
    header('Location: ' . 'cart.php');
    exit();
}

if(empty($purchase_error)){
    delete($db, $user_id);
}

 

// ヘッダー読み込み
require_once '../view/header_sub.php';

// Viewファイル読み込み
include_once '../view/purchase_view.php';