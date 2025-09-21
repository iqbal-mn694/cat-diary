<?php
if (!isset($pageTitle)) $pageTitle = 'Cat Care Diary';
?>
<!doctype html>
<html lang="id" data-theme="light"><!-- paksa Pico ke light -->
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= h($pageTitle) ?></title>

  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@picocss/pico@2/css/pico.min.css">
<link rel="stylesheet" href="<?= h(BASE_URL) ?>/assets/styles.css?v=3.1">


  <!-- Favicon (opsional) -->
  <link rel="icon" href="<?= h(BASE_URL) ?>/assets/img/favicon.svg" type="image/svg+xml">
</head>
<body class="cat-theme"><!-- hapus class 'container' di body -->
  <nav class="nav-flat">
    <ul><li><strong>Cat Care Diary</strong></li></ul>
    <ul>
      <li><a href="<?= h(BASE_URL) ?>/index.php">Dashboard</a></li>
      <li><a href="<?= h(BASE_URL) ?>/cats.php">Cats</a></li>
      <li><a href="<?= h(BASE_URL) ?>/routines.php">Routines</a></li>
      <li><a href="<?= h(BASE_URL) ?>/logs.php">Logs</a></li>
    </ul>
  </nav>

  <!-- Bungkus semua konten halaman di dalam main.container -->
  <main class="container app">
