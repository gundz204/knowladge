<?php
require_once __DIR__ . '/../../models/Progress.php';

$progress = new Progress();
$progress->updateProgress($_POST['user_id'], $_POST['video_id'], $_POST['progress']);
echo "saved";
