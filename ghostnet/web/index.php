<?php
session_start();
require 'db.php';
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $alias = trim($_POST['alias'] ?? '');
    if (!preg_match('/^[A-Za-z0-9_]{3,16}$/', $alias)) {
        $error = 'Alias must be 3-16 letters, numbers or underscores.';
    } else {
        $pdo = db();
        $pdo->prepare('INSERT OR IGNORE INTO players (alias) VALUES (?)')->execute([$alias]);
        $st = $pdo->prepare('SELECT id FROM players WHERE alias = ?');
        $st->execute([$alias]);
        $_SESSION['pid'] = $st->fetchColumn();
        header('Location: play.php'); exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>GhostNet</title><link rel="stylesheet" href="style.css"></head>
<body><main class="terminal">
  <h1>GHOSTNET<span class="cursor">_</span></h1>
  <p>Your real identity stays hidden. Pick an alias. Solve puzzles. Don't get traced.</p>
  <?php if ($error): ?><p class="warn"><?= htmlspecialchars($error) ?></p><?php endif; ?>
  <form method="post">
    <input name="alias" placeholder="alias" autocomplete="off" required>
    <button>Enter the network</button>
  </form>
</main></body></html>
