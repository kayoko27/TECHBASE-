<?php
declare(strict_types=1);
mb_internal_encoding('UTF-8');
date_default_timezone_set('Asia/Tokyo');

$csv = __DIR__ . '/m3-4.csv';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: m3-4.php'); // 直叩きは一覧へ戻す
    exit;
}

$name    = isset($_POST['name']) ? trim((string)$_POST['name']) : '';
$comment = isset($_POST['comment']) ? trim((string)$_POST['comment']) : '';

// ★名前またはコメントが空なら保存しないで戻る
if ($name === '' || $comment === '') {
    header('Location: m3-4.php');
    exit;
}

/* 採番：CSV の行数 + 1（初回は 1） */
$nextId = 1;
if (is_file($csv) && is_readable($csv)) {
    $rows = file($csv, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    $nextId = count($rows) + 1;
}

/* レコード作成 */
$record = [(string)$nextId, $name, $comment, date('Y/m/d H:i:s')];

/* 追記（排他ロック） */
$fp = fopen($csv, 'a');              // 無ければ新規作成される
if ($fp === false) {
    http_response_code(500);
    echo 'CSV に書き込めません（パス/権限を確認）';
    exit;
}
if (flock($fp, LOCK_EX)) {
    fputcsv($fp, $record);
    fflush($fp);
    flock($fp, LOCK_UN);
}
fclose($fp);

/* PRG（二重投稿防止） */
header('Location: m3-4.php');
exit;

