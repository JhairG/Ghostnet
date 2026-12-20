<?php
session_start();
require 'db.php';
if (!empty($_SESSION['pid'])) {
    db()->prepare('UPDATE players SET exposure=0, current_mission=1 WHERE id=?')->execute([$_SESSION['pid']]);
}
header('Location: play.php');
