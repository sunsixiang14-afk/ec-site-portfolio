<?php
     require_once('../config/const.php');
     $db = connectdb(); // ← 定数を使ってDB接続する

     function valid_cart($db){
            $result = [];
            $errors = [];
            $select = "SELECT c.user_id, p.product_id, i.image_name, p.product_name, p.price, s.stock_qty, c.product_qty FROM cart_table AS c JOIN product_table AS p ON c.product_id = p.product_id JOIN image_table AS i ON p.product_id = i.product_id JOIN stock_table AS s ON p.product_id = s.product_id WHERE c.user_id = ?";
            $stmt = $db -> prepare($select);
            $stmt -> bindValue(1, $_SESSION['user_id']);
            $stmt->execute();
            $rows = $stmt -> fetchAll(PDO::FETCH_ASSOC);

            foreach($rows as $row){
                //if($row['product_qty'] > $row['stock_qty']){
                    //$errors[] = $row['product_name'] . 'の在庫が足りません。在庫数は残り'. $row['stock_qty'] . '個です。';
                    //continue;
                //}

                $result[] = $row;
            }

            //if (!empty($errors)) {
                //$_SESSION['purchase_error'] = implode('', $errors);
                //return [];
            //}

            return $result;
        }

    function check_qty($db, $result){
        $errors = [];
        foreach($result as $row){
            if($row['product_qty'] > $row['stock_qty']){
                $errors[] = $row['product_name'] . 'の在庫が足りません。在庫数は残り'. $row['stock_qty'] . '個です。';
            }
        }

        if (!empty($errors)) {
            $_SESSION['purchase_error'] = implode('', $errors);
            return [];
        }

        return update_stock($db, $result);
    }

     function update_stock($db, $result){
            try {
                $db->beginTransaction();
    
                foreach($result as $row){
                    $product_id = $row['product_id'];
                    $product_qty = $row['product_qty'];
    
                    $update = "UPDATE stock_table SET stock_qty = stock_qty - :qty WHERE product_id = :id";
                    $stmt = $db->prepare($update);
                    $stmt->bindValue(':qty', $product_qty, PDO::PARAM_INT);
                    $stmt->bindValue(':id', $product_id, PDO::PARAM_INT);
    
                    if (!$stmt->execute()) {
                        throw new Exception('UPDATE failed for product_id: ' . $product_id);
                    }
                }
    
                $db->commit();
                //header('Location: ' . $_SERVER['PHP_SELF']);
                //exit();
    
            } catch (Exception $e) {
                $db->rollback();
                
            }
        }

        function delete($db, $user_id){
            try {
                $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
                $db->beginTransaction();

                $delete = "DELETE FROM cart_table WHERE user_id = ?";
                $stmt = $db->prepare($delete);
                $stmt->bindValue(1, (int)$user_id);
                $stmt->execute();

                $db->commit();

            } catch (Exception $e) {
                $db->rollBack();
            }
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