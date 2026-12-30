<?php
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
  header('Location: contact.php');
  exit;
}

$fields = [
  'name' => 'お名前',
  'companyName' => '会社名',
  'email' => 'メールアドレス',
  'age' => '年齢',
  'message' => 'お問い合わせ内容',
];

$values = [];
$errors = [];

foreach ($fields as $key => $label) {
  $raw = trim((string)($_POST[$key] ?? ''));
  if ($raw === '') {
    $errors[] = "{$label}が入力されていません。";
  }
  $values[$key] = htmlspecialchars($raw, ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="ja">
<head>
  <meta charset="UTF-8">
  <title>お問い合わせフォーム - 確認画面</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <header>
    <h2>お問い合わせフォーム - 確認画面</h2>
  </header>

  <aside class="sidebar">
    <ul>
      <li><a href="#">トップページ</a></li>
      <li><a href="#">人気投稿</a></li>
      <li><a href="#">エンジニアおすすめ商品</a></li>
      <li><a href="#">エンジニアおすすめ記事</a></li>
      <li><a href="#">投稿ページ</a></li>
    </ul>
  </aside>

  <main>
    <?php if (!empty($errors)): ?>
      <ul>
        <?php foreach ($errors as $error): ?>
          <li><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></li>
        <?php endforeach; ?>
      </ul>
      <div>
        <input type="button" value="戻る" onclick="history.back()">
      </div>
    <?php else: ?>
      <form action="send.php" method="post">
        <table border="3">
          <tr>
            <th>お名前</th>
            <td><?php echo $values['name']; ?></td>
          </tr>
          <tr>
            <th>会社名</th>
            <td><?php echo $values['companyName']; ?></td>
          </tr>
          <tr>
            <th>メールアドレス</th>
            <td><?php echo $values['email']; ?></td>
          </tr>
          <tr>
            <th>年齢</th>
            <td><?php echo $values['age']; ?></td>
          </tr>
          <tr>
            <th>お問い合わせ内容</th>
            <td><?php echo nl2br($values['message']); ?></td>
          </tr>
        </table>

        <input type="hidden" name="name" value="<?php echo $values['name']; ?>">
        <input type="hidden" name="companyName" value="<?php echo $values['companyName']; ?>">
        <input type="hidden" name="email" value="<?php echo $values['email']; ?>">
        <input type="hidden" name="age" value="<?php echo $values['age']; ?>">
        <input type="hidden" name="message" value="<?php echo $values['message']; ?>">

        <div>
          <input type="submit" value="送信">
        </div>
        <div>
          <input type="button" value="戻る" onclick="history.back()">
        </div>
      </form>
    <?php endif; ?>
  </main>

  <script src="style.js"></script>
</body>
</html>
