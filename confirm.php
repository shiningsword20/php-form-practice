<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="UTF-8">
    <title>ユーザー登録</title>
</head>

<body>
    <h1>ユーザー登録（2/3）確認</h1>
    <p>以下の内容で登録します。よろしいですか？</p>
    <?php
    $name = $_POST['name'];
    $email = $_POST['email'];
    $age = $_POST['age'];
    ?>

    <table border="1">
        <tr>
            <th>お名前</th>
            <td><?php echo htmlspecialchars($name); ?></td>
        </tr>
        <tr>
            <th>メールアドレス</th>
            <td><?php echo htmlspecialchars($email); ?></td>
        </tr>
        <tr>
            <th>年齢</th>
            <td><?php echo htmlspecialchars($age); ?>歳</td>
        </tr>
    </table>

    <?php echo "<br/>"; ?>
    <form action="input.php" , method="post">
        <input type="hidden" name="name" value="<?php echo htmlspecialchars($name) ?>">
        <input type="hidden" name="email" value="<?php echo htmlspecialchars($email) ?>">
        <input type="hidden" name="age" value="<?php echo htmlspecialchars($age) ?>">
        <button type="submit">戻る</button>
    </form>
    <form action="complete.php" method="post">
        <input type="hidden" name="name" value="<?php echo htmlspecialchars($name) ?>">
        <input type="hidden" name="email" value="<?php echo htmlspecialchars($email) ?>">
        <input type="hidden" name="age" value="<?php echo htmlspecialchars($age) ?>">
        <button type="submit">登録する</button>
    </form>
</body>
</html>
