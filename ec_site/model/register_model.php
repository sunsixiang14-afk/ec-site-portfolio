<?php
require_once('../config/const.php');

function server_sent($db){
    if($_SERVER['REQUEST_METHOD'] == 'POST'){
        $user_name = $_POST['user_name'];
        $password = $_POST['password'];
        return checker($db, $user_name, $password);
    }
    return '';
}

function checker($db, $user_name, $password){
    $err_message = [];

    if(empty($user_name) || empty($password)){
        $err_message[] = "ユーザ名かパスワードをいれてください";
        return $err_message;
    } elseif(5 > mb_strlen($user_name) || 8 > mb_strlen($password)){
        $err_message[] = "ユーザ名は５文字以上、パスワードは８文字以上入れてください";
        return $err_message;
    } elseif(!preg_match("/^[a-zA-Z0-9_]+$/", $user_name) || !preg_match("/^[a-zA-Z0-9_]+$/", $password)){
        $err_message[] = "半角英数字で入力してください";
        return $err_message;
    }

    $select = "SELECT user_name FROM users_table";
    if ($search_user_name = $db->query($select)) {
        foreach($search_user_name as $row){
            if($row['user_name'] === $user_name){
                $err_message[] = "ユーザ名はすでに存在しています";
                return $err_message;
            }
        }

        try {
            $db->setAttribute(PDO::ATTR_ERRMODE,PDO::ERRMODE_EXCEPTION);
            $db->beginTransaction();

            $date = date('Y-m-d');
            $insert = "INSERT INTO users_table (user_name, password, create_date, update_date) VALUES (?, ?, ?, ?)";
            $stmt = $db->prepare($insert);
            $stmt->bindValue(1, $user_name);
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $stmt->bindValue(2, $hashed_password);
            $stmt->bindValue(3, $date);
            $stmt->bindValue(4, $date);
            $stmt->execute();
            $db->commit();

            $message = "正常に登録できました";
            return $message;
        } catch (PDOException $e) {
            $db->rollBack();
            $err_message[] = "登録中にエラーが発生しました";
            return $err_message;
        }
    }
}