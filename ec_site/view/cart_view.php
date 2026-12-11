<style>
    table {
        border-collapse: collapse;
        width: 100%;
    }
    th, td {
        border: 1px solid #666;
        padding: 10px;
        text-align: center;
    }
    img {
        display: block;
        margin: auto;
    }

    main{
        padding-top:30px;
        width:70%;
        margin:0 auto;
    }

    .message{
        text-align:center;
    }

    .total{
        margin:20px;
        font-size:40px;
    }

    .flex{
        display:flex;
    }

    .result_btn{
        border:none;
        padding:20px 80px;
        background-color:#33CCFF;
        color:white;
        margin:20px;
        margin-left:500px;
    }
</style>
<main>

        <?php if (!empty($cart_error)) : ?>
            <p class="message" style="color:red;"><?php echo htmlspecialchars($cart_error, ENT_QUOTES, 'UTF-8'); ?></p>
        <?php elseif (!empty($cart_success)) : ?>
            <p class="message" style="color:green;"><?php echo htmlspecialchars($cart_success, ENT_QUOTES, 'UTF-8'); ?></p>
        <?php endif; ?>

    <table>
        <tr>
            <th>商品画像</th>
            <th>商品名</th>
            <th>削除ボタン</th>
            <th>価格</th>
            <th>数量</th>
        </tr>
        <?php foreach($results as $row){?>
            <tr class="content">
                <td><img src="<?php echo htmlspecialchars($row['image_name'], ENT_QUOTES, 'UTF-8'); ?>" width="100" height="100"></td>
                <td><?php print $row['product_name']; ?></td>
                <td>
                    <form method="post">
                        <input type="hidden" name="cart_id" value="<?php echo htmlspecialchars($row['cart_id'], ENT_QUOTES, 'UTF-8'); ?>">
                        <input type="submit" name="delete" value="削除する">
                    </form>
                </td>
                <td>￥<?php echo htmlspecialchars($row['price'], ENT_QUOTES, 'UTF-8'); ?></td>
                <td>
                    <form method="post" class="change_form">
                        <input type="hidden" name="cart_id" value="<?php echo htmlspecialchars($row['cart_id'], ENT_QUOTES, 'UTF-8'); ?>">
                        数量：<input type="text" name="stock_change" value="<?php echo htmlspecialchars($row['product_qty'], ENT_QUOTES, 'UTF-8'); ?>" data-original="<?php echo htmlspecialchars($row['product_qty'], ENT_QUOTES, 'UTF-8'); ?>">
                        <input type="submit" name="change_stock" value="変更"><br>
                        <span class="change_error" style="color:red;"></span>
                    </form>
                </td>
            </tr>
        <?php }?>
    </table>

    <div class="flex">
        <h2 class="total">小計：<?php echo htmlspecialchars($total_price, ENT_QUOTES, 'UTF-8'); ?>円</h2>
        <form action="purchase.php" method="post">
            <input type="submit" name="result_btn" value="購入する" class="result_btn">
        </form>
    </div>

    <script>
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
    </script>
</main>