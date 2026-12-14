<?php
require_once 'functions.php';

// ===========================================
// 1. CSVを読み込んで配列にする
// ===========================================
$rows = [];
if (file_exists(CSV_FILE)) {
    $file = fopen(CSV_FILE, 'r');
    if ($file === false) {
        exit('data/data.csv が読み込みできません。');
    }
    $first = true;
    // fgetcsv で1行ずつ配列として読む（ファイルの最後で false になる）
    while (($line = fgetcsv($file)) !== false) {
        if ($first) {           // 1行目は見出しなので読み飛ばす
            $first = false;
            continue;
        }
        if ($line === [null]) { // 空行は飛ばす
            continue;
        }
        $rows[] = $line;
    }
    fclose($file);
}

// 新しいお問い合わせが上に来るよう並べ替え
$rows = array_reverse($rows);

// ===========================================
// 2. 種別ごとの件数を集計
// ===========================================
$total     = count($rows);
$typeCount = array_fill_keys(array_keys($TYPE_LIST), 0);
$corpCount = 0;
foreach ($rows as $r) {
    if (isset($typeCount[$r[1]])) {
        $typeCount[$r[1]]++;
    }
    if ($r[2] === '法人') {
        $corpCount++;
    }
}

// ===========================================
// 3. 種別で絞り込み（?type=〇〇 で指定）
// ===========================================
$filter = $_GET['type'] ?? '';
if (array_key_exists($filter, $TYPE_LIST)) {
    $rows = array_filter($rows, fn($r) => $r[1] === $filter);
} else {
    $filter = '';
}
?>
<!DOCTYPE html>
<html lang="ja">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>お問い合わせ管理 | Passia</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@600;800&family=Noto+Sans+JP:wght@400;500;700&display=swap">
  <link rel="stylesheet" href="css/style.css">
</head>
<body>
  <?php include 'inc/header.php'; ?>

  <section class="page-title">
    <p class="en">ADMIN</p>
    <h1>お問い合わせ管理</h1>
  </section>

  <main class="container wide">
    <!-- 集計 -->
    <section class="stats">
      <div class="card stat">
        <p class="stat-label">総件数</p>
        <p class="stat-value"><?= $total ?><small>件</small></p>
      </div>
      <div class="card stat">
        <p class="stat-label">法人からの件数</p>
        <p class="stat-value"><?= $corpCount ?><small>件</small></p>
      </div>
      <div class="card stat stat-bars">
        <p class="stat-label">種別ごとの件数</p>
        <?php foreach ($typeCount as $t => $c):
          $pct = $total ? round($c / $total * 100) : 0; ?>
          <div class="bar-row">
            <span class="bar-name"><?= h($t) ?></span>
            <span class="bar"><span class="bar-<?= h($TYPE_LIST[$t]) ?>" style="width: <?= $pct ?>%"></span></span>
            <span class="bar-num"><?= $c ?></span>
          </div>
        <?php endforeach; ?>
      </div>
    </section>

    <!-- 絞り込み -->
    <nav class="filters">
      <a href="read.php" class="filter <?= $filter === '' ? 'active' : '' ?>">すべて（<?= $total ?>）</a>
      <?php foreach ($typeCount as $t => $c): ?>
        <a href="read.php?type=<?= urlencode($t) ?>" class="filter <?= $filter === $t ? 'active' : '' ?>"><?= h($t) ?>（<?= $c ?>）</a>
      <?php endforeach; ?>
    </nav>

    <!-- 一覧 -->
    <?php if (!$rows): ?>
      <div class="card empty">お問い合わせはまだありません。</div>
    <?php else: ?>
      <div class="card table-wrap">
        <table>
          <thead>
            <tr>
              <th>受付日時</th>
              <th>種別</th>
              <th>お名前 / 会社名</th>
              <th>連絡先</th>
              <th>件名・内容</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($rows as $r): ?>
              <tr>
                <td class="nowrap date"><?= h($r[0]) ?></td>
                <td class="nowrap"><span class="badge badge-<?= h($TYPE_LIST[$r[1]] ?? 'muted') ?>"><?= h($r[1]) ?></span></td>
                <td class="nowrap">
                  <strong><?= h($r[4] . ' ' . $r[5]) ?></strong>
                  <span class="sub"><?= h($r[6] . ' ' . $r[7]) ?></span>
                  <?php if ($r[3] !== ''): ?>
                    <span class="sub company"><?= h($r[3]) ?></span>
                  <?php else: ?>
                    <span class="sub"><?= h($r[2]) ?></span>
                  <?php endif; ?>
                </td>
                <td class="nowrap">
                  <a href="mailto:<?= h($r[8]) ?>"><?= h($r[8]) ?></a>
                  <span class="sub"><?= $r[9] !== '' ? h($r[9]) : '—' ?></span>
                </td>
                <td class="message">
                  <?php if ($r[10] !== ''): ?><strong><?= h($r[10]) ?></strong><?php endif; ?>
                  <p><?= nl2br(h($r[11])) ?></p>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    <?php endif; ?>
  </main>

  <?php include 'inc/footer.php'; ?>
</body>
</html>
