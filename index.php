<?php
require_once __DIR__ . '/config.php';
$pageTitle = $t['home_welcome'];

// Stats
$stats = [];
$stats['students'] = $conn->query("SELECT COUNT(*) FROM eleve")->fetch_row()[0];
$stats['subjects'] = $conn->query("SELECT COUNT(*) FROM matiere")->fetch_row()[0];
$stats['results']  = $conn->query("SELECT COUNT(*) FROM resultat")->fetch_row()[0];

require_once __DIR__ . '/includes/header.php';
?>

<div class="hero">
  <span class="hero-icon">🧑‍🎓</span>
  <h1><?= e($t['home_welcome']) ?> <span>!</span></h1>
  <p><?= e($t['home_desc']) ?></p>
</div>

<!-- Stats -->
<div class="stats-grid">
  <div class="stat-card">
    <div class="stat-icon">👨‍🎓</div>
    <div>
      <div class="stat-value" data-target="<?= $stats['students'] ?>">0</div>
      <div class="stat-label"><?= e($t['total_students']) ?></div>
    </div>
  </div>
  <div class="stat-card">
    <div class="stat-icon">📚</div>
    <div>
      <div class="stat-value" data-target="<?= $stats['subjects'] ?>">0</div>
      <div class="stat-label"><?= e($t['total_subjects']) ?></div>
    </div>
  </div>
  <div class="stat-card">
    <div class="stat-icon">📊</div>
    <div>
      <div class="stat-value" data-target="<?= $stats['results'] ?>">0</div>
      <div class="stat-label"><?= e($t['total_results']) ?></div>
    </div>
  </div>
</div>

<!-- Navigation Cards -->
<div class="nav-cards">
  <a href="<?= url('eleves/index.php') ?>" class="nav-card" id="card-students">
    <div class="nav-card-icon">👨‍🎓</div>
    <h3><?= e($t['home_students']) ?></h3>
    <p><?= e($t['home_students_desc']) ?></p>
  </a>
  <a href="<?= url('matieres/index.php') ?>" class="nav-card" id="card-subjects">
    <div class="nav-card-icon">📚</div>
    <h3><?= e($t['home_subjects']) ?></h3>
    <p><?= e($t['home_subjects_desc']) ?></p>
  </a>
  <a href="<?= url('resultats/index.php') ?>" class="nav-card" id="card-results">
    <div class="nav-card-icon">📊</div>
    <h3><?= e($t['home_results']) ?></h3>
    <p><?= e($t['home_results_desc']) ?></p>
  </a>
  <a href="<?= url('classement/index.php') ?>" class="nav-card" id="card-ranking">
    <div class="nav-card-icon">🏆</div>
    <h3><?= e($t['home_ranking']) ?></h3>
    <p><?= e($t['home_ranking_desc']) ?></p>
  </a>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
