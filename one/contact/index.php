<?php
$pageTitle = "Contact Us";
include "../includes/header.php";
require "../config/db.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $pdo->prepare("INSERT INTO contact_messages (name, email, subject, message) VALUES (?, ?, ?, ?)");
    $stmt->execute([$_POST['name'], $_POST['email'], $_POST['subject'], $_POST['message']]);
    echo "<p>✅ Thank you for contacting us. We’ll reply soon!</p>";
}
?>
<h2>Contact Us</h2>
<form method="post">
  <label>Name: <input type="text" name="name" required></label><br>
  <label>Email: <input type="email" name="email" required></label><br>
  <label>Subject: <input type="text" name="subject"></label><br>
  <label>Message: <textarea name="message" required></textarea></label><br>
  <button type="submit">Send</button>
</form>
<?php include "../includes/footer.php"; ?>
