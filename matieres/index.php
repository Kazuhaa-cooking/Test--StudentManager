<?php
require_once __DIR__ . '/../config.php';
$pageTitle = $t['subject_list'];

$filterFiliere = $_GET['filiere'] ?? '';
$filterAnnee   = $_GET['annee']   ?? '';

$where  = "WHERE 1=1";
$params = []; $types = "";

if ($filterFiliere) { $where .= " AND Filiere = ?"; $params[] = $filterFiliere; $types .= "s"; }
if ($filterAnnee)   { $where .= " AND AnneeM = ?";  $params[] = $filterAnnee;   $types .= "s"; }

$stmt = $conn->prepare("SELECT * FROM matiere $where ORDER BY Filiere, NomM");
if ($params) $stmt->bind_param($types, ...$params);
$stmt->execute();
$subjects = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt->close();

require_once __DIR__ . '/../includes/header.php';
?>

<div class="page-header">
  <div>
    <h1 class="page-title">📚 <?= e($t['subject_list']) ?></h1>
    <p class="page-subtitle"><?= count($subjects) ?> <?= e($t['results']) ?></p>
  </div>
  <a href="<?= url('add.php') ?>" class="btn btn-primary" id="btn-add-subject">
    ＋ <?= e($t['add_subject']) ?>
  </a>
</div>

<form method="get" class="filter-bar">
  <input type="hidden" name="lang"  value="<?= e($lang) ?>">
  <input type="hidden" name="theme" value="<?= e($theme) ?>">
  <label><?= e($t['filter']) ?> :</label>
  <select name="filiere" class="form-control" style="width:auto" onchange="this.form.submit()">
    <option value=""><?= e($t['all']) ?> — Filières</option>
    <?php foreach (FILIERES as $f): ?>
      <option value="<?= e($f) ?>" <?= $filterFiliere===$f?'selected':'' ?>><?= e($f) ?></option>
    <?php endforeach; ?>
  </select>
  <select name="annee" class="form-control" style="width:auto" onchange="this.form.submit()">
    <option value=""><?= e($t['all']) ?> — Années</option>
    <?php foreach (ANNEES as $a): ?>
      <option value="<?= e($a) ?>" <?= $filterAnnee===$a?'selected':'' ?>><?= e($a) ?></option>
    <?php endforeach; ?>
  </select>
  <?php if ($filterFiliere || $filterAnnee): ?>
    <a href="<?= url('index.php') ?>" class="btn btn-outline">✕ Réinitialiser</a>
  <?php endif; ?>
</form>

<div class="table-wrapper">
  <?php if (empty($subjects)): ?>
    <div class="empty-state">
      <div class="empty-icon">📚</div>
      <p><?= e($t['no_results']) ?></p>
    </div>
  <?php else: ?>
  <table id="subjects-table">
    <thead>
      <tr>
        <th><?= e($t['subject_code']) ?></th>
        <th><?= e($t['subject_name']) ?></th>
        <th><?= e($t['subject_coef']) ?></th>
        <th><?= e($t['subject_year']) ?></th>
        <th><?= e($t['subject_field']) ?></th>
        <th><?= e($t['actions']) ?></th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($subjects as $s): ?>
      <tr class="searchable">
        <td><span class="badge badge-honey">#<?= e($s['CodeM']) ?></span></td>
        <td><strong><?= e($s['NomM']) ?></strong></td>
        <td>
          <span class="badge badge-<?= $s['Coefficient']>=5?'error':($s['Coefficient']>=3?'warning':'success') ?>">
            ×<?= e($s['Coefficient']) ?>
          </span>
        </td>
        <td><?= e($s['AnneeM']) ?></td>
        <td><span class="badge badge-blue"><?= e($s['Filiere']) ?></span></td>
        <td>
          <div class="td-actions">
            <a href="<?= url('edit.php', ['id'=>$s['CodeM']]) ?>" class="btn btn-outline btn-sm">✏️ <?= e($t['edit']) ?></a>
            <a href="<?= url('delete.php', ['id'=>$s['CodeM']]) ?>" class="btn btn-danger btn-sm">🗑</a>
          </div>
        </td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
  <?php endif; ?>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
