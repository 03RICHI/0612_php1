<?php
require_once 'functions.php';

// POST以外（URLを直接開いた等）はフォームへ戻す
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

// ===========================================
// 1. 値を受け取る（未送信なら空文字）
// ===========================================
$type        = $_POST['type'] ?? '';
$customer    = $_POST['customer'] ?? '';
$company     = trim($_POST['company'] ?? '');
$lastName    = trim($_POST['last_name'] ?? '');
$firstName   = trim($_POST['first_name'] ?? '');
$lastKana    = trim($_POST['last_kana'] ?? '');
$firstKana   = trim($_POST['first_kana'] ?? '');
$mail        = trim($_POST['mail'] ?? '');
$mailConfirm = trim($_POST['mail_confirm'] ?? '');
$tel         = trim($_POST['tel'] ?? '');
$subject     = trim($_POST['subject'] ?? '');
$message     = trim($_POST['message'] ?? '');
$agree       = $_POST['agree'] ?? '';

// ===========================================
// 2. サーバー側でもチェック（JSは無効化できるため）
// ===========================================
$errors = [];

if (!array_key_exists($type, $TYPE_LIST)) {
    $errors[] = 'お問い合わせ種別を選択してください。';
}
if (!in_array($customer, $CUSTOMER_LIST, true)) {
    $errors[] = 'お客様区分を選択してください。';
}
if ($customer === '法人' && $company === '') {
    $errors[] = '会社名・団体名を入力してください。';
}
if ($customer !== '法人') {
    $company = '';  // 個人なら会社名は保存しない
}
if ($lastName === '' || $firstName === '') {
    $errors[] = 'お名前（姓・名）を入力してください。';
}
// 全角カタカナ（と長音・スペース）だけか
if (!preg_match('/^[ァ-ヶー　 ]+$/u', $lastKana) || !preg_match('/^[ァ-ヶー　 ]+$/u', $firstKana)) {
    $errors[] = 'フリガナは全角カタカナで入力してください。';
}
if (!filter_var($mail, FILTER_VALIDATE_EMAIL)) {
    $errors[] = 'メールアドレスを正しく入力してください。';
} elseif ($mail !== $mailConfirm) {
    $errors[] = 'メールアドレス（確認用）が一致しません。';
}
if ($tel !== '' && !preg_match('/^0[0-9-]{9,12}$/', $tel)) {
    $errors[] = '電話番号は半角数字とハイフンで入力してください。';
}
if ($message === '') {
    $errors[] = 'お問い合わせ内容を入力してください。';
} elseif (mb_strlen($message) > 2000) {
    $errors[] = 'お問い合わせ内容は2000文字以内で入力してください。';
}
if ($agree !== '1') {
    $errors[] = '個人情報の取り扱いに同意してください。';
}

// ===========================================
// 3. エラーがなければCSVに保存
// ===========================================
if (!$errors) {
    // 1行分のデータ（配列）。並びは CSV_HEADER と同じ
    $row = [
        date('Y-m-d H:i:s'),
        $type, $customer, $company,
        $lastName, $firstName, $lastKana, $firstKana,
        $mail, $tel, $subject, $message,
    ];

    $isNew = !file_exists(CSV_FILE);

    // 追記モード "a" で開く
    $file = fopen(CSV_FILE, 'a');
    if ($file === false) {
        exit('data/data.csv に書き込みできません。');
    }
    flock($file, LOCK_EX);               // 同時に書き込まれないようロック
    if ($isNew) {
        fwrite($file, "\xEF\xBB\xBF");   // BOM（Excelで開いても文字化けしない）
        fputcsv($file, CSV_HEADER);      // 見出し行
    }
    // fputcsv はカンマや改行を含む文字も正しく1行に書いてくれる
    fputcsv($file, $row);
    flock($file, LOCK_UN);
    fclose($file);
}
?>
<!DOCTYPE html>
<html lang="ja">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= $errors ? '入力エラー' : '送信完了' ?> | Passia</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@600;800&family=Noto+Sans+JP:wght@400;500;700&display=swap">
  <link rel="stylesheet" href="css/style.css">
</head>
<body>
  <?php include 'inc/header.php'; ?>

  <section class="page-title">
    <p class="en">CONTACT</p>
    <h1>お問い合わせ</h1>
  </section>

  <main class="container">
    <ol class="steps">
      <li class="<?= $errors ? 'current' : 'done' ?>"><span>1</span>入力</li>
      <li class="<?= $errors ? '' : 'current' ?>"><span>2</span>送信完了</li>
    </ol>

    <?php if ($errors): ?>
      <div class="card result">
        <h2 class="result-title error-title">入力内容をご確認ください</h2>
        <ul class="error-list">
          <?php foreach ($errors as $e): ?>
            <li><?= h($e) ?></li>
          <?php endforeach; ?>
        </ul>
        <a class="btn btn-primary" href="javascript:history.back()">入力画面に戻る</a>
      </div>
    <?php else: ?>
      <div class="card result">
        <div class="check-icon"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12l5 5 9-10"/></svg></div>
        <h2 class="result-title">お問い合わせを受け付けました</h2>
        <p class="result-lead"><?= h($lastName . ' ' . $firstName) ?> 様<br>
          お問い合わせいただき、ありがとうございます。<br>
          内容を確認のうえ、3営業日以内に担当者よりご連絡いたします。</p>

        <dl class="summary">
          <dt>お問い合わせ種別</dt><dd><span class="badge badge-<?= h($TYPE_LIST[$type]) ?>"><?= h($type) ?></span></dd>
          <?php if ($company !== ''): ?>
            <dt>会社名</dt><dd><?= h($company) ?></dd>
          <?php endif; ?>
          <dt>メールアドレス</dt><dd><?= h($mail) ?></dd>
          <dt>件名</dt><dd><?= $subject !== '' ? h($subject) : '—' ?></dd>
          <dt>お問い合わせ内容</dt><dd><?= nl2br(h($message)) ?></dd>
        </dl>

        <a class="btn btn-primary" href="index.php">お問い合わせトップへ戻る</a>
      </div>
    <?php endif; ?>
  </main>

  <?php include 'inc/footer.php'; ?>
</body>
</html>
