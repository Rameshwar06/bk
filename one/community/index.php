<?php
$pageTitle = "Community";
include "../includes/header.php";
require "../config/db.php";

$stmt = $pdo->query("SELECT p.id, p.content, u.name, p.created_at 
                     FROM posts p 
                     JOIN users u ON u.id = p.user_id
                     WHERE p.status='active' 
                     ORDER BY p.created_at DESC LIMIT 10");
$posts = $stmt->fetchAll();
?>
<h2>Community Posts</h2>
<?php foreach($posts as $post): ?>
  <div class="post">
    <h4><?= htmlspecialchars($post['name']) ?></h4>
    <p><?= nl2br(htmlspecialchars($post['content'])) ?></p>
    <small><?= $post['created_at'] ?></small>
  </div>
<?php endforeach; ?>
<?php include "../includes/footer.php"; ?>
