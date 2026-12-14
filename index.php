<?php require_once 'functions.php'; ?>
<!DOCTYPE html>
<html lang="ja">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>お問い合わせ | Passia</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@600;800&family=Noto+Sans+JP:wght@400;500;700&display=swap">
  <link rel="stylesheet" href="css/style.css">
</head>
<body>
  <?php include 'inc/header.php'; ?>

  <!-- ページタイトル -->
  <section class="page-title">
    <p class="en">CONTACT</p>
    <h1>お問い合わせ</h1>
  </section>

  <main class="container">
    <!-- 進行ステップ -->
    <ol class="steps">
      <li class="current"><span>1</span>入力</li>
      <li><span>2</span>送信完了</li>
    </ol>

    <p class="lead">Passiaに関するお問い合わせは、以下のフォームよりお送りください。<br>
      内容を確認のうえ、3営業日以内に担当者よりご連絡いたします。</p>

    <form id="contact" class="card form" action="write.php" method="post" novalidate>

      <!-- 1. お問い合わせ種別 -->
      <div class="row">
        <label class="row-label" for="type">お問い合わせ種別<span class="tag-req">必須</span></label>
        <div class="row-input">
          <select id="type" name="type" required>
            <option value="">選択してください</option>
            <?php foreach ($TYPE_LIST as $type => $color): ?>
              <option value="<?= h($type) ?>"><?= h($type) ?></option>
            <?php endforeach; ?>
          </select>
          <p class="hint" id="typeHint" hidden></p>
          <p class="error" data-for="type"></p>
        </div>
      </div>

      <!-- 2. お客様区分 -->
      <div class="row">
        <span class="row-label">お客様区分<span class="tag-req">必須</span></span>
        <div class="row-input">
          <div class="choices">
            <?php foreach ($CUSTOMER_LIST as $i => $c): ?>
              <label class="choice"><input type="radio" name="customer" value="<?= h($c) ?>" <?= $i === 0 ? 'checked' : '' ?>><?= h($c) ?></label>
            <?php endforeach; ?>
          </div>
        </div>
      </div>

      <!-- 3. 会社名（法人のときだけ表示） -->
      <div class="row" id="companyRow" hidden>
        <label class="row-label" for="company">会社名・団体名<span class="tag-req">必須</span></label>
        <div class="row-input">
          <input type="text" id="company" name="company" maxlength="100" placeholder="例）株式会社サンプル">
          <p class="error" data-for="company"></p>
        </div>
      </div>

      <!-- 4. お名前 -->
      <div class="row">
        <span class="row-label">お名前<span class="tag-req">必須</span></span>
        <div class="row-input">
          <div class="two-col">
            <input type="text" name="last_name" maxlength="30" placeholder="姓：山田" aria-label="姓">
            <input type="text" name="first_name" maxlength="30" placeholder="名：太郎" aria-label="名">
          </div>
          <p class="error" data-for="name"></p>
        </div>
      </div>

      <!-- 5. フリガナ -->
      <div class="row">
        <span class="row-label">フリガナ<span class="tag-req">必須</span></span>
        <div class="row-input">
          <div class="two-col">
            <input type="text" name="last_kana" maxlength="30" placeholder="セイ：ヤマダ" aria-label="セイ">
            <input type="text" name="first_kana" maxlength="30" placeholder="メイ：タロウ" aria-label="メイ">
          </div>
          <p class="error" data-for="kana"></p>
        </div>
      </div>

      <!-- 6. メールアドレス＋確認用 -->
      <div class="row">
        <label class="row-label" for="mail">メールアドレス<span class="tag-req">必須</span></label>
        <div class="row-input">
          <input type="email" id="mail" name="mail" maxlength="100" placeholder="例）info@example.com">
          <input type="email" id="mail_confirm" name="mail_confirm" maxlength="100" placeholder="確認のため、もう一度入力してください" class="mt" autocomplete="off">
          <p class="error" data-for="mail"></p>
        </div>
      </div>

      <!-- 7. 電話番号 -->
      <div class="row">
        <label class="row-label" for="tel">電話番号<span class="tag-any">任意</span></label>
        <div class="row-input">
          <input type="tel" id="tel" name="tel" maxlength="13" placeholder="例）03-1234-5678">
          <p class="error" data-for="tel"></p>
        </div>
      </div>

      <!-- 8. 件名 -->
      <div class="row">
        <label class="row-label" for="subject">件名<span class="tag-any">任意</span></label>
        <div class="row-input">
          <input type="text" id="subject" name="subject" maxlength="100" placeholder="例）法人向けプランについて">
        </div>
      </div>

      <!-- 9. お問い合わせ内容 -->
      <div class="row">
        <label class="row-label" for="message">お問い合わせ内容<span class="tag-req">必須</span></label>
        <div class="row-input">
          <textarea id="message" name="message" rows="7" maxlength="2000" placeholder="お問い合わせ内容をご記入ください"></textarea>
          <p class="counter"><span id="count">0</span> / 2000文字</p>
          <p class="error" data-for="message"></p>
        </div>
      </div>

      <!-- 10. 個人情報の取り扱い -->
      <div class="privacy">
        <p class="privacy-title">個人情報の取り扱いについて</p>
        <div class="privacy-box">
          <p>Passia（以下「当社」）は、お問い合わせフォームでお預かりした個人情報を、以下のとおり取り扱います。</p>
          <ol>
            <li>利用目的：お問い合わせへの回答、およびそれに付随するご連絡のために利用します。</li>
            <li>第三者提供：法令に基づく場合を除き、ご本人の同意なく第三者に提供しません。</li>
            <li>管理：個人情報への不正アクセス、紛失、漏えいを防ぐため、適切な安全対策を行います。</li>
            <li>開示等の請求：ご本人からの開示・訂正・削除のご請求には、速やかに対応します。</li>
          </ol>
        </div>
        <label class="agree"><input type="checkbox" id="agree" name="agree" value="1">個人情報の取り扱いに同意する</label>
      </div>

      <div class="submit-area">
        <button type="submit" id="submitBtn" class="btn btn-primary" disabled>送信する</button>
        <p class="submit-note" id="submitNote">「個人情報の取り扱いに同意する」にチェックを入れてください</p>
      </div>
    </form>
  </main>

  <?php include 'inc/footer.php'; ?>
  <script src="js/main.js"></script>
</body>
</html>
