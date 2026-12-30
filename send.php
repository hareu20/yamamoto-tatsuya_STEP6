<?php
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
  header('Location: contact.php');
  exit;
}

$name = $_POST['name'] ?? '';
$companyName = $_POST['companyName'] ?? '';
$email = $_POST['email'] ?? '';
$age = $_POST['age'] ?? '';
$message = $_POST['message'] ?? '';

$to = 'example@example.com';
$subject = 'お問い合わせがありました';
$body = "名前：{$name}\n"
      . "会社名：{$companyName}\n"
      . "メールアドレス：{$email}\n"
      . "年齢：{$age}\n"
      . "お問い合わせ内容：\n{$message}\n";

$safeEmail = str_replace(["\r", "\n"], '', $email);
$headers = "From: {$safeEmail}";

if (mail($to, $subject, $body, $headers)) {
  $resultMessage = 'お問い合わせが送信されました。ありがとうございます！';
} else {
  $resultMessage = 'お問い合わせの送信に失敗しました。';
}
?>
<!DOCTYPE html>
<html lang="ja">
<head>
  <meta charset="UTF-8">
  <title>お問い合わせフォーム - 送信完了画面</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <header>
    <h1>お問い合わせフォーム - 送信完了画面</h1>
  </header>

  <main>
    <p><?php echo htmlspecialchars($resultMessage, ENT_QUOTES, 'UTF-8'); ?></p>
    <p><a href="contact.php">お問い合わせフォームに戻る</a></p>
  </main>

  <script src="style.js"></script>
</body>
</html>
