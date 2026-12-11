<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header('Location: ../index.php');
    exit();
}

//modelファイルの読み込み
require_once '../model/product_model.php';

$db = connectdb();

if(isset($_POST['cart_btn'])){
    $message = update_cart($db);
    $_SESSION['success_message'] = $message;
    header('Location: ' . $_SERVER['REQUEST_URI']);
    exit;
}

if(isset($_POST['search_button'])){
    $search_results = search_product($db);
    require_once '../view/header_main.php';
    include_once '../view/product_search_view.php';
    exit;
}

$results = selected_product($db);


// ヘッダー読み込み
require_once '../view/header_main.php';

// Viewファイル読み込み
include_once '../view/product_view.php';