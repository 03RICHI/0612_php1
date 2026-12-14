<?php
// ===========================================
// 共通関数・設定
// ===========================================

// 日本時間にする（XAMPPの初期設定は日本時間ではないため）
date_default_timezone_set('Asia/Tokyo');

// CSVファイルの保存先
define('CSV_FILE', __DIR__ . '/data/data.csv');

// CSVの見出し行（1行目）
define('CSV_HEADER', [
    '受付日時', 'お問い合わせ種別', 'お客様区分', '会社名',
    '姓', '名', 'セイ', 'メイ', 'Email', '電話番号', '件名', 'お問い合わせ内容',
]);

// お問い合わせ種別 => 色（Passiaのメインカラー＋サブカラー。css/style.css の --c-〇〇）
$TYPE_LIST = [
    '製品・サービスについて' => 'main',
    '資料請求・お見積り'     => 'blue',
    'ご利用中のサポート'     => 'green',
    '協業・取引のご提案'     => 'purple',
    '採用について'           => 'teal',
    'IR・株式について'       => 'indigo',
    '取材・広報について'     => 'dark',
    'その他'                 => 'muted',
];

// お客様区分
$CUSTOMER_LIST = ['個人', '法人'];

// XSS対策：画面に出す文字は必ずこれを通す
function h($string)
{
    return htmlspecialchars((string)$string, ENT_QUOTES, 'UTF-8');
}
