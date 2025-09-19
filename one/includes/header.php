<?php
if (!isset($pageTitle)) $pageTitle = "Bhakti Social App";
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title><?= htmlspecialchars($pageTitle) ?></title>
  <link rel="stylesheet" href="/assets/css/style.css">
</head>
<body>
  <header>
    <h1>🙏 Bhakti Social App</h1>
    <nav>
      <a href="/index.php">Home</a>
      <a href="/community/">Community</a>
      <a href="/prayers/">Prayers</a>
      <a href="/festival/">Festivals</a>
      <a href="/temples/">Temples</a>
      <a href="/contact/">Contact</a>
    </nav>
  </header>
  <main>
