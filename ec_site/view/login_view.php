<style>
    main{
        text-align:center;
    }

    main h2{
        margin-top:50px;
        margin-bottom:30px;
    }

    .submit{
        padding:10px 40px;
        border:none;
        color:white;
        background-color:#33CCFF;
    }
</style>    

<main>
    <h2>ログイン</h2>

    <?php if(isset($err_message)):?>
        <p style="color:red;"><?php echo htmlspecialchars($err_message, ENT_QUOTES, 'UTF-8'); ?></p>
    <?php endif; ?>

    <form action="index.php" method="post">
        <label for="user_name">ユーザー名：</label><br>
        <input type="text" name="user_name" required><br>

        <label for="password">パスワード：</label><br>
        <input type="password" name="password" required><br><br>

        <input type="submit" value="ログイン" class="submit">
    </form>

    <p><a href="controller/register.php">新規登録はこちらへ</a></p>
</main>