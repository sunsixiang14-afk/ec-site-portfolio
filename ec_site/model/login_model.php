<?php
require_once('config/const.php');

//ユーザ名は$_POST['user_id']
//パスワードは$_POST['password']

function check_login($db, $user_name, $password){
    $login_place = 'ユーザ名かパスワードが一致してないです';
    $select = "SELECT user_id, user_name, password FROM users_table WHERE user_name = :user_name";
    $stmt = $db->prepare($select);
    $stmt->bindValue(':user_name', $user_name, PDO::PARAM_STR);
    $stmt->execute();
    $rows = $stmt -> fetchAll(PDO::FETCH_ASSOC);

        foreach($rows as $row){
            if($row['user_name'] === 'ec_admin' && password_verify($password, $row['password']) && $row['user_id'] == 1){
                $_SESSION['user_id'] = $row['user_id'];
                $login_place = 'admin';
                break;
            } elseif(password_verify($password, $row['password'])){
                $_SESSION['user_id'] = $row['user_id'];
                $login_place = 'user';
                break;
            }
        }
    return $login_place;
}

function server_check($db){
    if($_SERVER['REQUEST_METHOD'] == 'POST'){
        $user_name = $_POST['user_name'];
        $password = $_POST['password'];
        return check_login($db, $user_name, $password);
    }
    return '';
}