<?php
    require_once('../config/const.php');

    function add_list($db){
        if($_SERVER['REQUEST_METHOD'] == 'POST'){
            if (!isset($_POST['add'])) {
                return [];
            }
            $product_name = $_POST['product_name'];
            $price = $_POST['price'];
            $stock_qty = $_POST['stock_qty'];
            $image_name = $_FILES['image_name'];
            $public_flg = $_POST['public_flg'];
            return check_list($db, $product_name, $price, $stock_qty, $image_name, $public_flg);
        }
        return '';
    }

    function check_list($db, $product_name, $price, $stock_qty, $image_name, $public_flg){
        $err_message=[];
        if(empty($product_name) || empty($price) || empty($stock_qty) || !isset($public_flg)){
            $err_message[] = "商品名、価格、在庫数、ステータスを正しく入力してください";
            return $err_message;
        }elseif(!preg_match("/^[0-9]+$/", $price) || $price < 0){
            $err_message[] = "価格は0以上の半角数字で入力してください";
            return $err_message;
        }elseif(!preg_match("/^[0-9]+$/", $stock_qty) || $stock_qty < 0){
            $err_message[] = "在庫数は0以上の半角数字で入力してください";
            return $err_message;
        }elseif(!isset($image_name) || $image_name['error'] !== 0){
            $err_message[] = "画像ファイルを正しく選択してください";
            return $err_message;
        }else{
            $mime = mime_content_type($image_name['tmp_name']);
            if($mime !== 'image/png' && $mime !== 'image/jpeg'){
                $err_message[] = "PNGまたはJPEG形式の画像を選んでください";
                return $err_message;
            }
        }
        if(empty($err_message)){
            return insert_file($db, $product_name, $price, $stock_qty, $image_name, $public_flg);
        }
        return $err_message;
    }

    function insert_file($db, $product_name, $price, $stock_qty, $image_name, $public_flg){
        $ext = pathinfo($image_name['name'], PATHINFO_EXTENSION);
        $filename = uniqid() . '.' . $ext;
        $save_dir = __DIR__ . '/../img/';
        $save = $save_dir . $filename;
        if(move_uploaded_file($image_name['tmp_name'], $save)){
            $image_path = '/ec_site/img/' . $filename;
            $date = date('Y-m-d');
            try{
                $db->setAttribute(PDO::ATTR_ERRMODE,PDO::ERRMODE_EXCEPTION);
                $db->beginTransaction();

                $insert_product = "INSERT INTO product_table (product_name, price, public_flg, create_date, update_date) VALUES (?,?,?,?,?)";
                $stmt = $db->prepare($insert_product);
                $stmt->bindValue(1, $product_name);
                $stmt->bindValue(2, $price);
                $stmt->bindValue(3, $public_flg);
                $stmt->bindValue(4, $date);
                $stmt->bindValue(5, $date);
                $stmt->execute();
                $product_id = $db->lastInsertId(); 

                $insert_image = "INSERT INTO image_table (product_id, image_name, create_date, update_date) VALUES (?,?,?,?)";
                $stmt = $db->prepare($insert_image);
                $stmt->bindValue(1, $product_id);
                $stmt->bindValue(2, $image_path);
                $stmt->bindValue(3, $date);
                $stmt->bindValue(4, $date);
                $stmt->execute();
                
                $insert_stock = "INSERT INTO stock_table (product_id, stock_qty, create_date, update_date) VALUES (?,?,?,?)";
                $stmt = $db->prepare($insert_stock);
                $stmt->bindValue(1, $product_id);
                $stmt->bindValue(2, $stock_qty);
                $stmt->bindValue(3, $date);
                $stmt->bindValue(4, $date);
                $stmt->execute();

                $db->commit();
            }catch(PDOException $e){
                $db->rollBack();
            }
        }
    }

    function select($db){
        $result = [];
        $select = "SELECT p.product_id, p.product_name, p.price, p.public_flg, i.image_name, s.stock_qty, p.create_date, p.update_date FROM product_table AS p JOIN image_table AS i ON p.product_id = i.product_id JOIN stock_table AS s ON p.product_id = s.product_id";
        $stmt = $db->prepare($select);
        $stmt->execute();
        $rows = $stmt -> fetchAll(PDO::FETCH_ASSOC);

            foreach($rows as $row){
                if ($row['public_flg'] == 1){
                    $row['setting'] = '非表示にする';
                    $row['color'] = '#ffffff';
                    $row['default'] = '';
                    $row['product_name'];
                    $row['price'];
                    $row['image_name'];
                    $row['stock_qty'];
                }else{
                    $row['setting'] = '表示にする';
                    $row['color'] = '#808080';
                    $row['default'] = 'none';
                    $row['product_name'];
                    $row['price'];
                    $row['image_name'];
                    $row['stock_qty'];
                }
                $result[] = $row;
            }
        return $result;
    }

    function update($db){
        if(isset($_POST['toggle_public'])){
            $product_id = $_POST['product_id'];
            $current = (int)$_POST['current_flg'];
            $new_flag = ($current === 1) ? 0 : 1;

            $update = "UPDATE product_table SET public_flg = :flag WHERE product_id = :id";
            $stmt = $db->prepare($update);
            $stmt->bindValue(':flag', $new_flag, PDO::PARAM_INT);
            $stmt->bindValue(':id', $product_id, PDO::PARAM_INT);

            try {
                $db->beginTransaction();
                if($stmt->execute()){
                    $db->commit();
                    header('Location: ' . $_SERVER['PHP_SELF']);
                    exit();
                } else {
                    throw new Exception('UPDATE failed');
                }
            } catch (Exception $e) {
                $db->rollback();
            }
        }
    }

    function delete($db){
        if(isset($_POST['delete'])){
            $product_id = (int)$_POST['product_id'];

            try{
                $db->setAttribute(PDO::ATTR_ERRMODE,PDO::ERRMODE_EXCEPTION);
                $db->beginTransaction();

                $delete_image = "DELETE FROM image_table WHERE product_id = :id";
                $stmt = $db->prepare($delete_image);
                $stmt->bindValue(':id', $product_id);
                $stmt->execute();

                $delete_stock = "DELETE FROM stock_table WHERE product_id = :id";
                $stmt = $db->prepare($delete_stock);
                $stmt->bindValue(':id', $product_id);
                $stmt->execute();

                $delete_product = "DELETE FROM product_table WHERE product_id = :id";
                $stmt = $db->prepare($delete_product);
                $stmt->bindValue(':id', $product_id);
                $stmt->execute();

                $db->commit();
                header('Location: ' . $_SERVER['PHP_SELF']);
                exit();
            }catch (Exception $e) {
                $db->rollBack();
                error_log("削除処理エラー: " . $e->getMessage());
                var_dump('catch');
                var_dump($e->getMessage());
            }

        }
    }

    function change($db){
        if(isset($_POST['change'])){
            $product_id = (int)$_POST['product_id'];
            $stock_change_raw = $_POST['stock_change'];

            if(!preg_match("/^[0-9]+$/", $stock_change_raw) || (int)$stock_change_raw < 0){
                $_SESSION['stock_error'] = "在庫数は0以上の半角数字で入力してください";
                header('Location: ' . $_SERVER['PHP_SELF']); 
                exit(); 
            }

            $stock_change = (int)$stock_change_raw;

            $change_qty = "UPDATE stock_table SET stock_qty = ? WHERE product_id = ?";
            $stmt = $db->prepare($change_qty);
            $stmt->bindValue(1, $stock_change);
            $stmt->bindValue(2, $product_id);

            try {
                $db->beginTransaction();
                if($stmt->execute()){
                    $db->commit();
                    $_SESSION['stock_success'] = "在庫数を正常に変更しました";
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