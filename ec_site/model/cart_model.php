<?php
     require_once('../config/const.php');

     function select_cart($db){
        $result = [];
        $select = "SELECT c.cart_id,i.image_name,p.product_name,p.price,c.product_qty FROM cart_table AS c JOIN product_table AS p ON c.product_id = p.product_id JOIN image_table AS i ON p.product_id = i.product_id WHERE c.user_id = ?";
        $stmt = $db -> prepare($select);
        $stmt -> bindValue(1, $_SESSION['user_id']);
        $stmt->execute();
        $rows = $stmt -> fetchAll(PDO::FETCH_ASSOC);
        foreach($rows as $row){
            $result[] = $row;
        }
        return $result;
     }

     function delete($db){
        if(isset($_POST['delete'])){
            $cart_id = (int)$_POST['cart_id'];

            try{
                $db->setAttribute(PDO::ATTR_ERRMODE,PDO::ERRMODE_EXCEPTION);
                $db->beginTransaction();

                $delete = "DELETE FROM cart_table WHERE cart_id = ?";
                $stmt = $db->prepare($delete);
                $stmt->bindValue(1, $cart_id);
                $stmt->execute();

                $db->commit();
                $_SESSION['cart_success'] = "正常に変更しました";
                header('Location: ' . $_SERVER['PHP_SELF']);
                exit();
            }catch (Exception $e) {
                $db->rollBack();
            }

        }
     }

     function change_stock($db){
        if(isset($_POST['change_stock'])){
            $cart_id = (int)$_POST['cart_id'];
            $stock_change_raw = $_POST['stock_change'];

            if(!preg_match("/^[0-9]+$/", $stock_change_raw) || (int)$stock_change_raw < 0){
                $_SESSION['cart_error'] = "0以上の半角数字で入力してください";
                header('Location: ' . $_SERVER['PHP_SELF']); 
                exit(); 
            }

            $stock_change = (int)$stock_change_raw;

            $change_qty = "UPDATE cart_table SET product_qty = ? WHERE cart_id = ?";
            $stmt = $db->prepare($change_qty);
            $stmt->bindValue(1, $stock_change);
            $stmt->bindValue(2, $cart_id);

            try {
                $db->beginTransaction();
                if($stmt->execute()){
                    $db->commit();
                    $_SESSION['cart_success'] = "正常に変更しました";
                    header('Location: ' . $_SERVER['PHP_SELF']);
                    exit();
                } else {
                    throw new Exception('UPDATE failed');
                }
            } catch (Exception $e) {
                $db->rollback();
            }
        }
        return [];
     }

     function total_calc($db){
        $total_price = [];
        $total_select = "SELECT c.product_qty,p.price FROM cart_table AS c JOIN product_table AS p ON c.product_id = p.product_id WHERE c.user_id = ?";
        $stmt = $db -> prepare($total_select);
        $stmt -> bindValue(1, $_SESSION['user_id']);
        $stmt->execute();
        $rows = $stmt -> fetchAll(PDO::FETCH_ASSOC);
        foreach($rows as $row){
            $total_price[] = $row['price'] * $row['product_qty'];
        }
        return array_sum($total_price);

     }