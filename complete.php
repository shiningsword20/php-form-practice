<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="UTF-8">
    <title>ユーザー登録</title>
</head>

<body>
    <h1>ユーザー登録（3/3）完了</h1>
    <?php
    $name = $_POST['name'];
    $email = $_POST['email'];
    $age = $_POST['age'];

    echo $name."さん、登録が完了しました！";
    echo "<br/><br/>";
    echo "確認メールを ".$email." に送信しました。";
    echo "<br/><br/>";
    ?>

    <a href="input.php">最初に戻る</a>
</body>
</html>