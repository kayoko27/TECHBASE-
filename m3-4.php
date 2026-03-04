<?php
declare(strict_types=1);
mb_internal_encoding('UTF-8');
date_default_timezone_set('Asia/Tokyo');

$filename = __DIR__ . '/m3-4.csv';
if (!is_file($filename)) {
    // 初回用に空ファイルを作成（読み込み時の警告回避）
    touch($filename);
}

// CSV を配列に読み込み
$rows = [];
if (($fp = fopen($filename, 'r')) !== false) {
    while (($data = fgetcsv($fp, 0, ',', '"', '\\')) !== false) {
        // 想定: [ID, Name, Comment, Datetime]
        if (count($data) >= 4) {
            $rows[] = $data;
        }
    }
    fclose($fp);
}

// 新しい投稿を上に表示
$rows = array_reverse($rows);
?>
<!DOCTYPE html>
<html lang="ja">
<head>
<meta charset="UTF-8">
<title>みんなの掲示板</title>
<style>
  body { font-family: -apple-system,BlinkMacSystemFont,"Segoe UI",Roboto,"Helvetica Neue",Arial,sans-serif; line-height:1.6; padding:24px; }
  form { margin-bottom:16px; }
  label { display:inline-block; min-width:5em; }
  input[type="text"]{ width:320px; padding:8px; margin:4px 0; }
  input[type="submit"]{ padding:8px 16px; }
  .comment-block { border-bottom: 1px solid #ddd; padding: 12px 0; }
  .comment-meta { margin-bottom: 4px; }
  .comment-name { font-weight: bold; margin-right: 8px; }
  .comment-time { color: #888; font-size: 0.9em; }
  .comment-body { margin-left: 0.5em; line-height: 1.5; word-break: break-word; }
  .muted { color:#666; }
</style>
</head>
<body>

<!-- 入力フォーム（投稿は post3-4.php へ） -->
<form method="post" action="./post3-4.php">
  <div><label for="name">名前</label><input id="name" name="name" type="text" placeholder="名前" required></div>
  <div><label for="comment">コメント</label><input id="comment" name="comment" type="text" placeholder="コメント" required></div>
  <div><input type="submit" value="送信"></div>
</form>

<?php if (count($rows) === 0): ?>
  <p class="muted">まだ投稿はありません。</p>
<?php else: ?>
  <?php foreach ($rows as $r): ?>
    <div class="comment-block">
      <div class="comment-meta">
        <span class="comment-name"><?= htmlspecialchars($r[1], ENT_QUOTES, 'UTF-8') ?></span>
        <span class="comment-time"><?= htmlspecialchars($r[3], ENT_QUOTES, 'UTF-8') ?></span>
      </div>
      <div class="comment-body">
        <?php
          $safe = htmlspecialchars($r[2], ENT_QUOTES, 'UTF-8');
          echo nl2br($safe); // 改行を可視化
        ?>
      </div>
    </div>
  <?php endforeach; ?>
<?php endif; ?>

</body>
</html>
