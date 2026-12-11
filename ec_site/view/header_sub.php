<!-- include/view/header_main.php -->
<!DOCTYPE html>
<html lang="ja">
<head>
  <meta charset="UTF-8">
  <title>ECサイト</title>
  <style>
    *{
      padding:0px;
      margin:0px;
    }

    header{
      background-color:#33CCFF;
      height: 80px;
    }

    header h1{
      color: white;
      padding:20px 30px;
      float:left;
    }

    .list li{
        float:right;
        padding: 20px;
        list-style: none;
        border:none;
        color:white;
    }
  </style>
</head>
<body>
  <header>
    <h1>ECサイト</h1>
    <div class="list">
        <ul>
            <li><a href="product.php">商品一覧</a></li>
            <li><a href="logout.php">ログアウト</a></li>
        </ul>
    </div>
  </header>