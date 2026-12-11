<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="utf-8">
    <title>商品管理ページ</title>
    <style>
        *{
            padding:0px;
            margin-top:0px;
            margin-bottom:0px;
            margin-right:5px;
            margin-left:5px;
        }

        table {
            border-collapse: collapse;
            width: 100%;
        }
        th, td {
            border: 1px solid #666;
            padding: 10px;
            text-align: center;
        }
        tr:nth-child(even) {
            background-color: #ddd;
        }
        img {
            display: block;
            margin: auto;
        }

        .form1{
            width:40px;
        }
    </style>
</head>
<body>
    <h2>商品管理</h2>

    <?php if (!empty($_SESSION['success_message'])): ?>
        <p class="message" style="color:green;"><?php echo $_SESSION['success_message']; ?></p>
        <?php unset($_SESSION['success_message']); ?>
    <?php endif; ?>

    <form method="post" enctype="multipart/form-data" id="product_register">
        <p>商品名　　：<input type="text" name="product_name" required></p>
        <span id="product-name-error" style="color:red;"></span><br>

        <p>価格　　　：<input type="text" name="price" required></p>
        <span id="price-error" style="color:red;"></span><br>

        <p>個数　　　：<input type="text" name="stock_qty" required></p>
        <span id="stock-error" style="color:red;"></span><br>

        <p>商品画像　：<input type="file" name="image_name"></p>
        <span id="image-error" style="color:red;"></span><br>

        <p>ステータス：
            <select name="public_flg">
                <option value="1">公開</option>
                <option value="0">非公開</option>
            </select>    
        </p>

        <?php if (!empty($message)) : ?>
            <?php if (is_array($message)) : ?>
                <?php foreach ($message as $msg) : ?>
                <p class="message" style="color:red;"><?php echo htmlspecialchars($msg, ENT_QUOTES, 'UTF-8'); ?></p>
                <?php endforeach; ?>
            <?php else : ?>
                <p class="message" style="color:red;"><?php echo htmlspecialchars($message, ENT_QUOTES, 'UTF-8'); ?></p>
            <?php endif; ?>
        <?php endif; ?>
        <input type="submit" name="add" value="商品を登録">
        <a href="logout.php">ログアウト</a>

        <?php if (!empty($stock_error)) : ?>
            <p class="message" style="color:red;"><?php echo htmlspecialchars($stock_error, ENT_QUOTES, 'UTF-8'); ?></p>
        <?php elseif (!empty($stock_success)) : ?>
            <p class="message" style="color:green;"><?php echo htmlspecialchars($stock_success, ENT_QUOTES, 'UTF-8'); ?></p>
        <?php endif; ?>

    </form>

    <table>
        <tr>
            <th>商品画像</th>
            <th>商品名</th>
            <th>価格</th>
            <th>在庫数</th>
            <th>公開フラグ</th>
            <th>削除</th>
        </tr>
    <?php foreach($results as $row){?>
    <tr class="content" style="background-color: <?php echo $row['color']; ?> ;">
        <td><img src="<?php echo htmlspecialchars($row['image_name'], ENT_QUOTES, 'UTF-8'); ?>" width="100" height="100"></td>
        <td><?php print $row['product_name']; ?></td>
        <td>￥<?php echo htmlspecialchars($row['price'], ENT_QUOTES, 'UTF-8'); ?></td>
        <td>
            <form method="post" class="change_form">
                <input type="hidden" name="product_id" value="<?php echo htmlspecialchars($row['product_id'], ENT_QUOTES, 'UTF-8'); ?>">
                <input type="text" name="stock_change" class= "form1" value="<?php echo htmlspecialchars($row['stock_qty'], ENT_QUOTES, 'UTF-8'); ?>" data-original="<?php echo htmlspecialchars($row['stock_qty'], ENT_QUOTES, 'UTF-8'); ?>">
                <input type="submit" name="change" value="変更する"><br>
                <span class="change_error" style="color:red;"></span>
            </form>
        </td>
        <td>
            <form method="post">
                <input type="hidden" name="product_id" value="<?php echo htmlspecialchars($row['product_id'], ENT_QUOTES, 'UTF-8'); ?>">
                <input type="hidden" name="current_flg" value="<?= $row['public_flg'] ?>">
                <input type="submit" name="toggle_public" value="<?= $row['setting'] ?>">
            </form>
        </td>
        <td>
            <form method="post">
                <input type="hidden" name="product_id" value="<?php echo htmlspecialchars($row['product_id'], ENT_QUOTES, 'UTF-8'); ?>">
                <input type="submit" name="delete" value="削除する">
            </form>
        </td>
    </tr>
    <?php }?>
    </table>

    <script>
        const product_register = document.getElementById("product_register");
        const product_name = document.querySelector("input[name='product_name']");
        const price = document.querySelector("input[name='price']");
        const stock = document.querySelector("input[name='stock_qty']");
        const image = document.querySelector("input[name='image_name']");
        const product_name_error = document.getElementById("product-name-error");
        const price_error = document.getElementById("price-error");
        const stock_error = document.getElementById("stock-error");
        const image_error = document.getElementById("image-error");

        const change_forms = document.querySelectorAll(".change_form");

        change_forms.forEach(form => {
        const change = form.querySelector("input[name='stock_change']");
        const change_error = form.querySelector(".change_error");
        const originalValue = change.dataset.original;

            form.addEventListener("submit", function(e) {
                let valid = true;
                change_error.textContent = "";

                const change_validation = /^[0-9]+$/;

                if (!change_validation.test(change.value)) {
                    change_error.textContent = "半角数字で入力してください";
                    change.value = originalValue;
                    valid = false;
                }

                if (!valid) {
                    e.preventDefault();
                }
            });
        });

        product_register.addEventListener("submit", function(e) {
            let valid = true;
            price_error.textContent = "";
            stock_error.textContent = "";
            product_name_error.textContent = "";
            image_error.textContent = "";

            const price_validation = /^[0-9]+$/;
            const stock_validation = /^[0-9]+$/;
            const file = image.files[0];

            if (product_name.value.trim() === "") {
                product_name_error.textContent = "商品名を入力してください";
                valid = false;
            }

            if(!price_validation.test(price.value)){
                price_error.textContent = "価格は0以上の半角数字で入力してください";
                valid = false;
            }

            if(!stock_validation.test(stock.value)){
                stock_error.textContent = "在庫数は0以上の半角数字で入力してください";
                valid = false;
            }

            if (!file) {
                image_error.textContent = "商品画像を選択してください";
                valid = false;
            } else {
                const allowedTypes = ['image/jpeg', 'image/png'];
                if (!allowedTypes.includes(file.type)) {
                    image_error.textContent = "PNGまたはJPEG形式の画像を選んでください";
                    valid = false;
                }
            }

            if (!valid) {
                e.preventDefault();
            }

        });
    </script>

</body>
</html>