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
  <h2>ユーザー登録</h2>

  <?php if (!empty($_SESSION['success_message'])) : ?>
    <p style="color: green;"><?php echo htmlspecialchars($_SESSION['success_message'], ENT_QUOTES, 'UTF-8'); ?></p>
    <?php unset($_SESSION['success_message']); ?>
  <?php endif; ?>

  <?php if (!empty($err_message) && is_array($err_message)) : ?>
    <ul style="color:red;">
      <?php foreach ($err_message as $err) : ?>
        <li><?php echo htmlspecialchars($err, ENT_QUOTES, 'UTF-8'); ?></li>
      <?php endforeach; ?>
    </ul>
  <?php elseif (isset($message)) : ?>
    <p style="color:green;"><?php echo htmlspecialchars($message, ENT_QUOTES, 'UTF-8'); ?></p>
  <?php endif; ?>

  <form action="register.php" method="post" id="registerForm">
    <label for="user_name">ユーザー名：</label><br>
    <input type="text" name="user_name" required><br>
    <span id="username-error" style="color:red;"></span><br>

    <label for="password">パスワード：</label><br>
    <input type="password" name="password" required><br>
    <span id="password-error" style="color:red;"></span><br>

    <input type="submit" value="登録" class="submit">
  </form>

  <p><a href="../index.php">ログインはこちら</a></p>
  <script>
    const form = document.getElementById("registerForm");
    const username = document.querySelector("input[name='user_name']");
    const password = document.querySelector("input[name='password']");
    const usernameError = document.getElementById("username-error");
    const passwordError = document.getElementById("password-error");

    form.addEventListener("submit", function(e) {
      let valid = true;
      usernameError.textContent = "";
      passwordError.textContent = "";

      const usernamePattern = /^[a-zA-Z0-9_]{5,}$/;
      const passwordPattern = /^[a-zA-Z0-9_]{8,}$/;

      if (!usernamePattern.test(username.value)) {
        usernameError.textContent = "ユーザー名は5文字以上で、半角英数字とアンダースコアのみ使用できます";
        valid = false;
      }

      if (!passwordPattern.test(password.value)) {
        passwordError.textContent = "パスワードは8文字以上で、半角英数字とアンダースコアのみ使用できます";
        valid = false;
      }

      if (!valid) {
        e.preventDefault();
      }
    });
  </script>
</main>