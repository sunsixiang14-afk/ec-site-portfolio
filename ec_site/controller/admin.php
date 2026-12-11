<?php
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['user_id'] !== 1) {
    header('Location: ../index.php');
    exit();
}

//modelファイルの読み込み
require_once '../model/admin_model.php';

$db = connectdb();
if (isset($_POST['add'])) {
    $message = add_list($db);
    if (empty($message)) {
        $_SESSION['success_message'] = '正常に登録されました';
        header('Location: ' . $_SERVER['REQUEST_URI']);
        exit;
    }
} else {
    $message = '';
}

if(isset($_POST['change'])){
    change($db);
    header('Location: ' . $_SERVER['REQUEST_URI']);
    exit;
}

if(isset($_POST['toggle_public'])){
    update($db);
    header('Location: ' . $_SERVER['REQUEST_URI']);
    exit;
}


$results = select($db);

if(isset($_POST['delete'])){
    delete($db);
    header('Location: ' . $_SERVER['REQUEST_URI']);
    exit;
}

$stock_success = '';
if (isset($_SESSION['stock_success'])) {
    $stock_success = $_SESSION['stock_success'];
    unset($_SESSION['stock_success']); 
}

$stock_error = '';
if(isset($_SESSION['stock_error'])){
    $stock_error = $_SESSION['stock_error'];
    unset($_SESSION['stock_error']);
}

// Viewファイル読み込み
include_once '../view/admin_view.php';