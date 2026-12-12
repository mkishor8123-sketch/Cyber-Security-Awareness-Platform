<?php
require_once __DIR__ . '/functions.php';
$page = basename($_SERVER['PHP_SELF']);
?><!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="description" content="Learn to recognize phishing, digital arrest scams, malicious apps, and suspicious links.">
  <title><?= isset($pageTitle) ? e($pageTitle) . ' | ' : '' ?>Cyber Security Awareness Platform</title>
  <link rel="stylesheet" href="assets/css/style.css">
  <script src="assets/js/script.js" defer></script>
</head>
<body>
<a class="skip-link" href="#main-content">Skip to main content</a>
<header class="site-header">
  <div class="container nav-wrap">
    <a class="brand" href="index.php" aria-label="Cyber Security Awareness Platform home">
      <span class="brand-mark" aria-hidden="true">CS</span>
      <span>Cyber Security <strong>Awareness</strong></span>
    </a>
    <button class="menu-toggle" type="button" aria-expanded="false" aria-controls="main-nav">Menu</button>
    <nav id="main-nav" class="main-nav" aria-label="Main navigation">
      <a class="<?= $page === 'index.php' ? 'active' : '' ?>" href="index.php">Home</a>
      <a class="<?= $page === 'about.php' ? 'active' : '' ?>" href="about.php">About</a>
      <a class="<?= $page === 'phishing.php' ? 'active' : '' ?>" href="phishing.php">Phishing</a>
      <a class="<?= $page === 'digital-arrest.php' ? 'active' : '' ?>" href="digital-arrest.php">Digital Arrest</a>
      <a class="<?= $page === 'malicious-apps.php' ? 'active' : '' ?>" href="malicious-apps.php">Malicious Apps</a>
      <a class="<?= $page === 'quiz.php' ? 'active' : '' ?>" href="quiz.php">Quiz</a>
      <a class="<?= $page === 'report-scam.php' ? 'active' : '' ?>" href="report-scam.php">Report Scam</a>
    </nav>
  </div>
</header>
<main id="main-content">
