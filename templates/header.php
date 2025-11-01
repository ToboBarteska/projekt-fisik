<?php
// Hlavička webu
echo '<!DOCTYPE html>
<html lang="cs">
<head>
  <meta charset="UTF-8">
  <title>' . htmlspecialchars($projectName) . '</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <!-- AdminLTE a Font Awesome -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free@5.15.4/css/all.min.css">
</head>
<body class="hold-transition sidebar-mini layout-fixed">
<div class="wrapper">

<!-- Navbar -->
<nav class="main-header navbar navbar-expand navbar-white navbar-light">
  <ul class="navbar-nav">
    <li class="nav-item">
      <a class="nav-link" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars"></i></a>
    </li>
    <li class="nav-item d-none d-sm-inline-block">
      <a href="index.php" class="nav-link">Domů</a>
    </li>
  </ul>
</nav>

<!-- Sidebar -->
<aside class="main-sidebar sidebar-dark-primary elevation-4">
  <a href="index.php" class="brand-link">
    <span class="brand-text font-weight-light">' . htmlspecialchars($projectName) . '</span>
  </a>

  <div class="sidebar">';
include "templates/menu.php";
echo '</div>
</aside>

<!-- Obsah -->
<div class="content-wrapper p-3">';
?>