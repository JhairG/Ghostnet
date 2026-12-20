<?php
session_start();
require 'db.php';
if (empty($_SESSION['pid'])) { header('Location: index.php'); exit; }
$pdo = db();
$msg = '';

$st = $pdo->prepare('SELECT * FROM players WHERE id = ?');
$st->execute([$_SESSION['pid']]);
$p = $st->fetch(PDO::FETCH_ASSOC);

$ms = $pdo->prepare('SELECT * FROM missions WHERE id = ?');
$ms->execute([$p['current_mission']]);
$m = $ms->fetch(PDO::FETCH_ASSOC);

if ($m && $p['exposure'] < 100 && $_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['hint'])) {
        $p['exposure'] += 5; $msg = 'Hint: ' . $m['hint'];
    } elseif (strtolower(trim($_POST['answer'] ?? '')) === $m['answer']) {
        $p['current_mission']++; $msg = 'Access granted.';
    } else {
        $p['exposure'] += intdiv($m['trace'], 2); $msg = 'Wrong. The trace tightens.';
    }
    $pdo->prepare('UPDATE players SET exposure=?, current_mission=? WHERE id=?')
        ->execute([min(100, $p['exposure']), $p['current_mission'], $p['id']]);
    header('Location: play.php?m=' . urlencode($msg)); exit;
}
$msg = $_GET['m'] ?? '';
$lost = $p['exposure'] >= 100;
$won = !$m && !$lost;
?>
<!DOCTYPE html>
<html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>GhostNet</title><link rel="stylesheet" href="style.css"></head>
<body><main class="terminal">
  <p>Alias: <b><?= htmlspecialchars($p['alias']) ?></b></p>
  <div class="bar"><div style="width:<?= (int)$p['exposure'] ?>%"></div></div>
  <p class="small">Exposure <?= (int)$p['exposure'] ?>%</p>
  <?php if ($msg): ?><p class="warn"><?= htmlspecialchars($msg) ?></p><?php endif; ?>

  <?php if ($lost): ?>
    <h2>TRACE COMPLETE</h2><p>Your mask is gone. Game over.</p>
    <a href="reset.php">Start over</a>
  <?php elseif ($won): ?>
    <h2>YOU WIN</h2><p><?= htmlspecialchars($p['alias']) ?> vanishes into the network.</p>
    <a href="reset.php">Play again</a>
  <?php else: ?>
    <h2>Mission <?= (int)$m['id'] ?>: <?= htmlspecialchars($m['title']) ?></h2>
    <p><?= htmlspecialchars($m['briefing']) ?></p>
    <form method="post">
      <input name="answer" placeholder="answer" autocomplete="off" autofocus>
      <button>Submit</button>
      <button name="hint" value="1" class="ghost" formnovalidate>Hint (+5%)</button>
    </form>
  <?php endif; ?>
</main></body></html>
