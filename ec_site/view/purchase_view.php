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

    .finish{
        text-align:center;
    }
</style>

<main>

        <?php if (!empty($purchase_error)) : ?>
            <p class="message" style="color:red;"><?php echo htmlspecialchars($purchase_error, ENT_QUOTES, 'UTF-8'); ?></p>
        <?php elseif (!empty($purchase_success)) : ?>
            <p class="message" style="color:green;"><?php echo htmlspecialchars($purchase_success, ENT_QUOTES, 'UTF-8'); ?></p>
        <?php endif; ?>

        <h2 class="finish" style="color:green;">購入が完了しました、ありがとうございました！</h2>

    <table>
        <tr>
            <th>商品画像</th>
            <th>商品名</th>
            <th>価格</th>
            <th>数量</th>
        </tr>
        <?php if (is_array($results)) : ?>
            <?php foreach($results as $row): ?>
                <tr>
                    <td><img src="<?php echo htmlspecialchars($row['image_name'], ENT_QUOTES, 'UTF-8'); ?>" width="100" height="100"></td>
                    <td><?php print $row['product_name']; ?></td>
                    <td>￥<?php echo htmlspecialchars($row['price'], ENT_QUOTES, 'UTF-8'); ?></td>
                    <td>数量：<?php echo htmlspecialchars($row['product_qty'], ENT_QUOTES, 'UTF-8'); ?></td>
                </tr>
            <?php endforeach; ?>
        <?php endif; ?>
    </table>
    
    <div class="flex">
        <h2 class="total">小計：<?php echo htmlspecialchars($total_price, ENT_QUOTES, 'UTF-8'); ?>円</h2>
    </div>
</main>