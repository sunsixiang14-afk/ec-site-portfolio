<style>
    .contents{
        border:1px solid #000;
        width:180px;
        height:200px;
        text-align:center;
        float:left;
        margin:2px;
        padding:3px 0px;
    }

    main{
        width:70%;
        margin:0 auto;
    }

    .cart{
        padding:5px 10px;
    }
</style>
<main>

    <div class="back">
        <a href="product.php">商品一覧ページへ戻る</a>
    </div>

    <div>
        <h2>検索結果一覧</h2>
        <?php if(!empty($_SESSION['success_message'])):?>
            <p class="message" style="color:green"><?php echo htmlspecialchars($_SESSION['success_message'], ENT_QUOTES, 'UTF-8')?></p>
            <?php unset($_SESSION['success_message']); ?>
        <?php endif;?>
    </div>

    <?php
        foreach($search_results as $row){
            echo '<div class="contents">';
            echo '  <img src="' . $row['image_name'] . '" width="100px" height="100px">';
            echo '  <p>' . htmlspecialchars($row['product_name'], ENT_QUOTES, 'UTF-8') .'</p>';
            echo '  <p>' . htmlspecialchars($row['price'], ENT_QUOTES, 'UTF-8') .'円</p>';
            echo "  <form method='post' action='product.php'>";
            echo '      <input type="submit" name="cart_btn" class="cart" style="pointer-events:'.$row['stat'].'; opacity: '.$row['opacity'].'" value='.htmlspecialchars($row['cart_setting'], ENT_QUOTES, 'UTF-8').'>';
            echo '      <input type="hidden" name="product_id" value='.htmlspecialchars($row['product_id'], ENT_QUOTES, 'UTF-8').'>';
            echo "  </form>";
            echo '</div>';
        }
    ?>
</main>