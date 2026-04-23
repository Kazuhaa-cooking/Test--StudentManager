<?php
// Base path for the application
$base = '/gestion-notes/';

// Toggle URLs
$toggleTheme = ($theme === 'dark') ? 'light' : 'dark';
$toggleLang  = ($lang === 'fr') ? 'en' : 'fr';
$toggleLangLabel = ($lang === 'fr') ? 'EN' : 'FR';
$toggleThemeIcon = ($theme === 'dark') ? '☀️' : '🌙';

// Build nav links
$sections = [
    ''          => ['icon' => '🏠', 'label' => $t['nav_home']],
    'eleves'    => ['icon' => '👨‍🎓', 'label' => $t['nav_students']],
    'matieres'  => ['icon' => '📚', 'label' => $t['nav_subjects']],
    'resultats' => ['icon' => '📊', 'label' => $t['nav_results']],
    'classement'=> ['icon' => '🏆', 'label' => $t['nav_ranking']],
];
?>
<!DOCTYPE html>
<html lang="<?= $lang ?>" data-theme="<?= $theme ?>">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="<?= e($t['app_subtitle']) ?>">
  <title><?= e($pageTitle ?? $t['app_name']) ?> — <?= e($t['app_name']) ?></title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link rel="stylesheet" href="<?= $base ?>css/style.css?v=<?= filemtime(__DIR__ . '/../css/style.css') ?>">
</head>
<body>

<!-- Background blobs -->
<div class="bg-blobs" aria-hidden="true">
  <div class="blob blob-1"></div>
  <div class="blob blob-2"></div>
  <div class="blob blob-3"></div>
  <div class="blob blob-4"></div>
  <div class="blob blob-small blob-5"></div>
  <div class="blob blob-small blob-6"></div>
  <div class="blob blob-small blob-7"></div>
  <div class="blob blob-small blob-8"></div>
</div>

<div id="app-wrapper">

  <!-- Navigation -->
  <nav class="navbar" role="navigation" aria-label="Navigation principale">
    <div class="nav-inner">
      <a href="<?= url($base . 'index.php') ?>" class="nav-brand">
        🧑‍🎓 <span><?= e($t['app_name']) ?></span>
      </a>
      <div class="nav-links">
        <?php foreach ($sections as $section => $info):
          $href = $section === '' ? $base . 'index.php' : $base . $section . '/index.php';
          $isActive = ($section === '' && $currentSection === 'gestion-notes')
                   || ($section !== '' && $currentSection === $section);
        ?>
        <a href="<?= url($href) ?>" class="nav-link <?= $isActive ? 'active' : '' ?>">
          <?= $info['icon'] ?> <?= e($info['label']) ?>
        </a>
        <?php endforeach; ?>
      </div>
      <div class="nav-controls">
        <a href="<?= url($_SERVER['PHP_SELF'], ['lang' => $toggleLang]) ?>" class="lang-toggle" title="Switch language" id="lang-toggle-btn">
          🌐 <?= $toggleLangLabel ?>
        </a>
        <a href="<?= url($_SERVER['PHP_SELF'], ['theme' => $toggleTheme]) ?>" class="btn-icon" title="Toggle theme" id="theme-toggle-btn">
          <?= $toggleThemeIcon ?>
        </a>
      </div>
    </div>
  </nav>

  <!-- Flash Messages -->
  <?php if (isset($_SESSION['flash'])): ?>
  <div class="main-content" style="padding-bottom:0">
    <div class="alert alert-<?= e($_SESSION['flash']['type']) ?>">
      <?= $_SESSION['flash']['type'] === 'success' ? '✅' : '❌' ?>
      <?= e($_SESSION['flash']['msg']) ?>
    </div>
  </div>
  <?php unset($_SESSION['flash']); endif; ?>

  <!-- Main Content -->
  <main class="main-content" id="main-content">
