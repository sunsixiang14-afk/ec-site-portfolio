<?php
    require_once('../config/const.php');

    function selected_product($db){
        $result = [];
        $select = "SELECT p.product_id, p.product_name, p.price, p.public_flg, i.image_name, s.stock_qty, p.create_date, p.update_date FROM product_table AS p JOIN image_table AS i ON p.product_id = i.product_id JOIN stock_table AS s ON p.product_id = s.product_id WHERE p.public_flg = :flag";
        $stmt = $db->prepare($select);
        $stmt->bindValue(':flag', 1, PDO::PARAM_INT);
        $stmt->execute();
        $rows = $stmt -> fetchAll(PDO::FETCH_ASSOC);
        
            foreach($rows as $row){
                if((int)$row['stock_qty'] === 0){
                    $row['cart_setting'] = '売り切れ';
                    $row['stat'] = 'none';
                    $row['opacity'] = 0.5;
                }else{
                    $row['cart_setting'] = 'カートに入れる';
                    $row['stat'] = '';
                    $row['opacity'] = 1;
                }
                $result[] = $row;
            }
        return $result;
    }

    function update_cart($db){
        $success_message = "";
        if(isset($_POST['cart_btn'])){
            $product_id = $_POST['product_id'];
            $user_id = $_SESSION['user_id'];
            $date = date('Y-m-d');
            $select = "SELECT product_qty FROM cart_table WHERE user_id = ? AND product_id = ?";
            $stmt = $db->prepare($select);
            $stmt->bindValue(1, $user_id);
            $stmt->bindValue(2, $product_id);
            $stmt->execute();
            $row = $stmt->fetch();
            if ($row) {
                // レコードが存在する場合はUPDATE
                try {
                    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
                    $db->beginTransaction();

                    $update = "UPDATE cart_table SET product_qty = product_qty + 1 WHERE user_id = ? AND product_id = ?";
                    $stmt = $db->prepare($update);
                    $stmt->bindValue(1, $user_id);
                    $stmt->bindValue(2, $product_id);
                    $stmt->execute();
                    $db->commit();
                    $success_message = "カートに追加しました！";
                } catch(PDOException $e) {
                    $db->rollBack();
                }
            } else {
                // レコードが存在しない場合はINSERT
                try {
                    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
                    $db->beginTransaction();

                    $insert = "INSERT INTO cart_table (user_id, product_id, product_qty, create_date, update_date) VALUES (?, ?, ?, ?, ?)";
                    $stmt = $db->prepare($insert);
                    $stmt->bindValue(1, $user_id);
                    $stmt->bindValue(2, $product_id);
                    $stmt->bindValue(3, 1);
                    $stmt->bindValue(4, $date);
                    $stmt->bindValue(5, $date);
                    $stmt->execute();
                    $db->commit();
                    $success_message = "カートに追加しました！";
                } catch(PDOException $e) {
                    $db->rollBack();
                }
            }
            return $success_message;
        }
        return $success_message;
    }

function search_product($db){
    $result = [];

    if (isset($_POST['search_button']) && !empty(trim($_POST['search']))) {
        $result = [];
        $search = $_POST['search'];
        $sql = "SELECT p.product_id, p.product_name, p.price, p.public_flg, i.image_name, s.stock_qty FROM product_table AS p JOIN image_table AS i ON p.product_id = i.product_id JOIN stock_table AS s ON p.product_id = s.product_id WHERE p.product_name LIKE :search AND p.public_flg = 1";
        $stmt = $db->prepare($sql);
        $stmt->bindValue(':search', '%' . $search . '%', PDO::PARAM_STR);
        $stmt->execute();
        $search_result = $stmt->fetchAll(PDO::FETCH_ASSOC);

        foreach($search_result as $row){
            if((int)$row['stock_qty'] === 0){
                $row['cart_setting'] = '売り切れ';
                $row['stat'] = 'none';
                $row['opacity'] = 0.5;
            }else{
                $row['cart_setting'] = 'カートに入れる';
                $row['stat'] = '';
                $row['opacity'] = 1;
            }
            $result[] = $row;
        }
    }

    return $result;
}