<?php
$pageTitle = "Festivals";
include "../includes/header.php";
require "../config/db.php";

$stmt = $pdo->query("SELECT * FROM events WHERE event_type='public' AND status='scheduled' ORDER BY start_datetime ASC");
$events = $stmt->fetchAll();
?>
<h2>Upcoming Festivals</h2>
<?php foreach($events as $event): ?>
  <div class="event">
    <h3><?= htmlspecialchars($event['title']) ?></h3>
    <p><?= nl2br(htmlspecialchars($event['description'])) ?></p>
    <p><strong>Date:</strong> <?= $event['start_datetime'] ?></p>
  </div>
<?php endforeach; ?>
<?php include "../includes/footer.php"; ?>
