<?php
require_once __DIR__ . '/../config.php';
$pageTitle = $t['ranking_title'];

$filterFiliere = $_GET['filiere'] ?? '';
$filterAnnee   = $_GET['annee']   ?? '';

$where = "WHERE 1=1";
$params = []; $types = "";
if ($filterFiliere) { $where .= " AND e.Filiere = ?"; $params[] = $filterFiliere; $types .= "s"; }
if ($filterAnnee)   { $where .= " AND e.Annee   = ?"; $params[] = $filterAnnee;   $types .= "s"; }

$stmt = $conn->prepare("
    SELECT e.Code, e.Nom, e.Prenom, e.Filiere, e.Annee, e.Sexe,
           IFNULL(
               SUM(r.Note * m.Coefficient) / NULLIF(SUM(m.Coefficient), 0),
               0
           ) AS Moyenne,
           COUNT(r.CodeM) AS NbNotes
    FROM eleve e
    LEFT JOIN resultat r ON e.Code = r.Code
    LEFT JOIN matiere  m ON r.CodeM = m.CodeM
    $where
    GROUP BY e.Code
    ORDER BY Moyenne DESC, e.Nom ASC
");
if ($params) $stmt->bind_param($types, ...$params);
$stmt->execute();
$students = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt->close();

// Determine mention
function getMention(float $avg, array $t): string {
    if ($avg >= 18) return '<span class="badge badge-success">' . $t['mention_excel'] . '</span>';
    if ($avg >= 16) return '<span class="badge badge-success">' . $t['mention_vgood'] . '</span>';
    if ($avg >= 14) return '<span class="badge badge-blue">'    . $t['mention_good']  . '</span>';
    if ($avg >= 12) return '<span class="badge badge-warning">' . $t['mention_avg']   . '</span>';
    if ($avg >= 10) return '<span class="badge badge-warning">' . $t['mention_pass']  . '</span>';
    return '<span class="badge badge-error">' . $t['mention_fail'] . '</span>';
}

$maxAvg = !empty($students) ? max(array_column($students,'Moyenne')) : 20;

require_once __DIR__ . '/../includes/header.php';
?>

<div class="page-header">
  <div>
    <h1 class="page-title">🏆 <?= e($t['ranking_title']) ?></h1>
    <p class="page-subtitle"><?= e($t['ranking_desc']) ?></p>
  </div>
</div>

<!-- Filters -->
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
    <a href="<?= url('index.php') ?>" class="btn btn-outline">✕</a>
  <?php endif; ?>
</form>

<!-- Ranking Table -->
<div class="table-wrapper">
  <?php if (empty($students)): ?>
    <div class="empty-state">
      <div class="empty-icon">🏆</div>
      <p><?= e($t['no_results']) ?></p>
    </div>
  <?php else: ?>
  <table id="ranking-table">
    <thead>
      <tr>
        <th style="width:60px"><?= e($t['ranking_rank']) ?></th>
        <th><?= e($t['ranking_student']) ?></th>
        <th><?= e($t['ranking_field']) ?></th>
        <th><?= e($t['ranking_year']) ?></th>
        <th style="min-width:200px"><?= e($t['ranking_avg']) ?></th>
        <th><?= e($t['ranking_mention']) ?></th>
        <th><?= e($t['actions']) ?></th>
      </tr>
    </thead>
    <tbody>
      <?php
      $rank = 1; $prevAvg = -1; $displayRank = 1;
      foreach ($students as $i => $s):
        $avg = (float)$s['Moyenne'];
        if ($i > 0 && $avg < $prevAvg) $displayRank = $rank;
        $rank++;
        $prevAvg = $avg;
        $rankClass = $displayRank <= 3 ? "rank-$displayRank" : '';
        $barPct = $maxAvg > 0 ? round(($avg/$maxAvg)*100, 1) : 0;
        $barColor = $avg>=14?'var(--success)':($avg>=10?'var(--warning)':'var(--error)');
      ?>
      <tr class="<?= $rankClass ?>">
        <td style="font-size:1.2rem;font-weight:900;text-align:center">
          <?php
            if ($displayRank===1) echo '🥇';
            elseif ($displayRank===2) echo '🥈';
            elseif ($displayRank===3) echo '🥉';
            else echo "#$displayRank";
          ?>
        </td>
        <td>
          <strong><?= e($s['Prenom'] . ' ' . $s['Nom']) ?></strong>
          <span style="margin-left:0.4rem;font-size:0.85rem"><?= $s['Sexe']==='M'?'♂':'♀' ?></span>
        </td>
        <td><span class="badge badge-blue"><?= e($s['Filiere']) ?></span></td>
        <td><?= e($s['Annee']) ?></td>
        <td>
          <div class="avg-bar">
            <strong style="font-size:1rem;min-width:52px;color:<?= $barColor ?>"><?= number_format($avg,2) ?></strong>
            <div class="avg-bar-track">
              <div class="avg-bar-fill" data-width="<?= $barPct ?>" style="width:0;background:<?= $barColor ?>"></div>
            </div>
          </div>
        </td>
        <td><?= getMention($avg, $t) ?></td>
        <td>
          <a href="<?= url('../resultats/index.php', ['student'=>$s['Code']]) ?>" class="btn btn-outline btn-sm">📊 <?= e($t['view']) ?></a>
        </td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
  <?php endif; ?>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
