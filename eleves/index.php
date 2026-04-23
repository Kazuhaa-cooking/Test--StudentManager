<?php
require_once __DIR__ . '/../config.php';
$pageTitle = $t['student_list'];

// Build filter query
$whereClause = "WHERE 1=1";
$params = [];
$types  = "";

$filterFiliere = $_GET['filiere'] ?? '';
$filterAnnee   = $_GET['annee']   ?? '';
$filterSearch  = $_GET['q']       ?? '';

if ($filterFiliere) {
    $whereClause .= " AND Filiere = ?";
    $params[] = $filterFiliere;
    $types   .= "s";
}
if ($filterAnnee) {
    $whereClause .= " AND Annee = ?";
    $params[] = $filterAnnee;
    $types   .= "s";
}
if ($filterSearch) {
    $whereClause .= " AND (Nom LIKE ? OR Prenom LIKE ?)";
    $like = "%$filterSearch%";
    $params[] = $like; $params[] = $like;
    $types   .= "ss";
}

$sql  = "SELECT * FROM eleve $whereClause ORDER BY Nom, Prenom";
$stmt = $conn->prepare($sql);
if ($params) {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$students = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt->close();

require_once __DIR__ . '/../includes/header.php';
?>

<div class="page-header">
  <div>
    <h1 class="page-title">👨‍🎓 <?= e($t['student_list']) ?></h1>
    <p class="page-subtitle"><?= count($students) ?> <?= e($t['results']) ?></p>
  </div>
  <a href="<?= url('add.php') ?>" class="btn btn-primary" id="btn-add-student">
    ＋ <?= e($t['add_student']) ?>
  </a>
</div>

<!-- Filters -->
<form method="get" class="filter-bar" id="filter-form">
  <input type="hidden" name="lang"  value="<?= e($lang) ?>">
  <input type="hidden" name="theme" value="<?= e($theme) ?>">
  <label><?= e($t['filter']) ?> :</label>
  <select name="filiere" class="form-control" style="width:auto" onchange="this.form.submit()">
    <option value=""><?= e($t['all']) ?> — Filières</option>
    <?php foreach (FILIERES as $f): ?>
      <option value="<?= e($f) ?>" <?= $filterFiliere === $f ? 'selected' : '' ?>><?= e($f) ?></option>
    <?php endforeach; ?>
  </select>
  <select name="annee" class="form-control" style="width:auto" onchange="this.form.submit()">
    <option value=""><?= e($t['all']) ?> — Années</option>
    <?php foreach (ANNEES as $a): ?>
      <option value="<?= e($a) ?>" <?= $filterAnnee === $a ? 'selected' : '' ?>><?= e($a) ?></option>
    <?php endforeach; ?>
  </select>
  <input type="text" name="q" value="<?= e($filterSearch) ?>" placeholder="<?= e($t['search_student']) ?>" class="form-control" style="max-width:260px">
  <button type="submit" class="btn btn-outline">🔍 <?= e($t['search']) ?></button>
  <?php if ($filterFiliere || $filterAnnee || $filterSearch): ?>
    <a href="<?= url('index.php') ?>" class="btn btn-outline">✕</a>
  <?php endif; ?>
</form>

<!-- Table -->
<div class="table-wrapper">
  <?php if (empty($students)): ?>
    <div class="empty-state">
      <div class="empty-icon">👤</div>
      <p><?= e($t['no_results']) ?></p>
    </div>
  <?php else: ?>
  <table id="students-table">
    <thead>
      <tr>
        <th><?= e($t['student_code']) ?></th>
        <th><?= e($t['student_name']) ?></th>
        <th><?= e($t['student_fname']) ?></th>
        <th><?= e($t['student_dob']) ?></th>
        <th><?= e($t['student_sex']) ?></th>
        <th><?= e($t['student_year']) ?></th>
        <th><?= e($t['student_field']) ?></th>
        <th><?= e($t['student_avg']) ?></th>
        <th><?= e($t['actions']) ?></th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($students as $s): ?>
      <tr class="searchable">
        <td><span class="badge badge-honey">#<?= e($s['Code']) ?></span></td>
        <td><strong><?= e($s['Nom']) ?></strong></td>
        <td><?= e($s['Prenom']) ?></td>
        <td><?= date('d/m/Y', strtotime($s['Date_nais'])) ?></td>
        <td>
          <span class="badge badge-<?= $s['Sexe'] === 'M' ? 'm' : 'f' ?>">
            <?= $s['Sexe'] === 'M' ? '♂ ' . e($t['sex_male']) : '♀ ' . e($t['sex_female']) ?>
          </span>
        </td>
        <td><?= e($s['Annee']) ?></td>
        <td><span class="badge badge-blue"><?= e($s['Filiere']) ?></span></td>
        <td>
          <?php
            $avg = (float)$s['Moyenne'];
            $cls = $avg >= 14 ? 'note-good' : ($avg >= 10 ? 'note-avg' : 'note-bad');
          ?>
          <strong class="note-cell <?= $cls ?>"><?= number_format($avg, 2) ?>/20</strong>
        </td>
        <td>
          <div class="td-actions">
            <a href="<?= url('../resultats/index.php', ['student' => $s['Code']]) ?>" class="btn btn-outline btn-sm" title="Voir résultats">📊</a>
            <a href="<?= url('edit.php', ['id' => $s['Code']]) ?>" class="btn btn-outline btn-sm">✏️ <?= e($t['edit']) ?></a>
            <a href="<?= url('delete.php', ['id' => $s['Code']]) ?>" class="btn btn-danger btn-sm">🗑</a>
          </div>
        </td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
  <?php endif; ?>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
