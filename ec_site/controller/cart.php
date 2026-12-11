<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit();
}

//modelファイルの読み込み
require_once '../model/cart_model.php';

$db = connectdb();
$results = select_cart($db);
$total_price = total_calc($db);


if(isset($_POST['delete'])){
    delete($db);
    header('Location: ' . $_SERVER['REQUEST_URI']); 
    exit; 
}

if(isset($_POST['change_stock'])){
    change_stock($db);
    header('Location: ' . $_SERVER['REQUEST_URI']); 
    exit; 
}

$cart_success = '';
if (isset($_SESSION['cart_success'])) {
    $cart_success = $_SESSION['cart_success'];
    unset($_SESSION['cart_success']); 
}

$cart_error = '';
if(isset($_SESSION['cart_error'])){
    $cart_error = $_SESSION['cart_error'];
    unset($_SESSION['cart_error']);
}

if (isset($_SESSION['purchase_error'])) {
    $cart_error .= $_SESSION['purchase_error'];
    unset($_SESSION['purchase_error']);
}

// ヘッダー読み込み
require_once '../view/header_sub.php';

// Viewファイル読み込み
include_once '../view/cart_view.php';