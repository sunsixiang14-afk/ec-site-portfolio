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

    .search_bar{
        text-align:center;
        margin:5px;
    }

    .search{
        width:300px;
        padding-top:10px;
        padding-bottom:10px;
    }

    .search_button{
        padding:10px 20px;
        border:none;
        background-color:#33CCFF;
        color:white;
    }
</style>
<main>

    <div class="search_bar">
        <p>商品名を検索</p>
        <form method="post" action="product.php">
            <input type="text" name="search" class="search" required>
            <input type="submit" name="search_button" class="search_button" value="検索">
        </form>
    </div>

    <div>
        <h2>商品一覧</h2>
        <?php if(!empty($_SESSION['success_message'])):?>
            <p class="message" style="color:green"><?php echo htmlspecialchars($_SESSION['success_message'], ENT_QUOTES, 'UTF-8')?></p>
            <?php unset($_SESSION['success_message']); ?>
        <?php endif;?>
    </div>

    <?php
        foreach($results as $row){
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