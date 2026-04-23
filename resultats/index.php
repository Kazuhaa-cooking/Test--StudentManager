<?php
require_once __DIR__ . '/../config.php';
$pageTitle = $t['result_list'];

// Get all students for the dropdown
$allStudents = $conn->query("SELECT Code, Nom, Prenom, Filiere, Annee FROM eleve ORDER BY Nom, Prenom")->fetch_all(MYSQLI_ASSOC);

$selectedId = (int)($_GET['student'] ?? 0);
$student    = null;
$results    = [];
$totalWeightedSum = 0;
$totalCoefSum     = 0;
$computedAvg      = 0;

if ($selectedId) {
    // 1. Initialize grades to 0 if they don't exist
    initializeStudentGrades($conn, $selectedId);

    // 2. Handle POST save
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save_grades'])) {
        $grades = $_POST['grades'] ?? [];
        $stmt = $conn->prepare("UPDATE resultat SET Note = ? WHERE Code = ? AND CodeM = ?");
        
        foreach ($grades as $codeM => $note) {
            $noteVal = (float)$note;
            if ($noteVal >= 0 && $noteVal <= 20) {
                $cM = (int)$codeM;
                $stmt->bind_param("dii", $noteVal, $selectedId, $cM);
                $stmt->execute();
            }
        }
        $stmt->close();
        
        // Recalculate average
        updateStudentAverage($conn, $selectedId);
        
        $_SESSION['flash'] = ['type' => 'success', 'msg' => '✅ Notes enregistrées avec succès.'];
        redirect(url('index.php', ['student' => $selectedId]));
    }

    // 3. Load student info
    $stmt = $conn->prepare("SELECT * FROM eleve WHERE Code = ?");
    $stmt->bind_param("i", $selectedId);
    $stmt->execute();
    $student = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    // 4. Load results
    if ($student) {
        $stmt = $conn->prepare("
            SELECT r.Note, m.CodeM, m.NomM, m.Coefficient
            FROM resultat r
            JOIN matiere m ON r.CodeM = m.CodeM
            WHERE r.Code = ?
            ORDER BY m.NomM
        ");
        $stmt->bind_param("i", $selectedId);
        $stmt->execute();
        $results = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        $stmt->close();

        foreach ($results as $r) {
            $totalWeightedSum += $r['Note'] * $r['Coefficient'];
            $totalCoefSum     += $r['Coefficient'];
        }
        $computedAvg = $totalCoefSum > 0 ? $totalWeightedSum / $totalCoefSum : 0;
    }
}

require_once __DIR__ . '/../includes/header.php';
?>

<div class="page-header">
  <div>
    <h1 class="page-title">📊 <?= e($t['result_list']) ?></h1>
    <p class="page-subtitle">Sélectionnez un élève pour consulter et modifier ses notes.</p>
  </div>
</div>

<!-- Student selector -->
<div class="card" style="margin-bottom:1.5rem">
  <form method="get" style="display:flex;gap:1rem;align-items:flex-end;flex-wrap:wrap">
    <input type="hidden" name="lang"  value="<?= e($lang) ?>">
    <input type="hidden" name="theme" value="<?= e($theme) ?>">
    <div class="form-group" style="flex:1;min-width:250px;margin:0">
      <label for="student-select"><?= e($t['select_student']) ?></label>
      <select id="student-select" name="student" class="form-control" onchange="this.form.submit()">
        <option value="">— <?= e($t['select_student']) ?> —</option>
        <?php foreach ($allStudents as $s): ?>
          <option value="<?= $s['Code'] ?>" <?= $selectedId===$s['Code']?'selected':'' ?>>
            <?= e($s['Prenom'] . ' ' . $s['Nom']) ?> (<?= e($s['Filiere']) ?>)
          </option>
        <?php endforeach; ?>
      </select>
    </div>
  </form>
</div>

<?php if ($student): ?>
<!-- Student info banner -->
<div class="card card-honey" style="margin-bottom:1.5rem;display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:1rem">
  <div>
    <strong style="font-size:1.1rem"><?= e($student['Prenom'] . ' ' . $student['Nom']) ?></strong>
    <div style="color:var(--text-muted);font-size:0.85rem;margin-top:0.2rem">
      <?= e($student['Filiere']) ?> &nbsp;·&nbsp; <?= e($student['Annee']) ?>
      &nbsp;·&nbsp; <?= $student['Sexe']==='M' ? '♂' : '♀' ?>
    </div>
  </div>
  <div style="text-align:right">
    <div style="font-size:1.8rem;font-weight:900;color:var(--primary-dark)">
      <?= number_format($computedAvg, 2) ?>/20
    </div>
    <div style="font-size:0.8rem;color:var(--text-muted)">Moyenne générale</div>
  </div>
</div>

<!-- Results form -->
<div class="table-wrapper">
  <?php if (empty($results)): ?>
    <div class="empty-state">
      <div class="empty-icon">📝</div>
      <p>Aucune matière disponible pour la filière de cet élève.</p>
    </div>
  <?php else: ?>
  <form method="post" id="bulk-grades-form">
    <input type="hidden" name="lang"  value="<?= e($lang) ?>">
    <input type="hidden" name="theme" value="<?= e($theme) ?>">
    <input type="hidden" name="save_grades" value="1">
    
    <table id="results-table">
      <thead>
        <tr>
          <th><?= e($t['result_subject']) ?></th>
          <th><?= e($t['result_coef']) ?></th>
          <th style="min-width: 120px;"><?= e($t['result_note']) ?></th>
          <th><?= e($t['result_weighted']) ?></th>
          <th><?= e($t['actions']) ?></th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($results as $r):
          $note = (float)$r['Note'];
          $weighted = $note * $r['Coefficient'];
        ?>
        <tr>
          <td><strong><?= e($r['NomM']) ?></strong></td>
          <td><span class="badge badge-honey">×<?= e($r['Coefficient']) ?></span></td>
          <td>
            <input type="number" name="grades[<?= $r['CodeM'] ?>]" value="<?= number_format($note, 2, '.', '') ?>" class="form-control note-input" min="0" max="20" step="0.25" required style="max-width: 110px; padding: 0.4rem 0.6rem; font-weight: bold; color: var(--primary-dark);">
          </td>
          <td style="color:var(--text-muted)"><?= number_format($weighted,2) ?></td>
          <td>
            <div class="td-actions">
              <button type="button" class="btn btn-danger btn-sm reset-note-btn" title="Remettre à 0">🗑</button>
            </div>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
      <tfoot>
        <tr class="summary-row">
          <td><strong>Total</strong></td>
          <td><strong><?= number_format($totalCoefSum, 2) ?></strong></td>
          <td colspan="2"><strong>Moyenne : <?= number_format($computedAvg, 2) ?>/20</strong></td>
          <td style="text-align: right;">
            <button type="submit" class="btn btn-primary">💾 <?= e($t['save']) ?></button>
          </td>
        </tr>
      </tfoot>
    </table>
  </form>
  <?php endif; ?>
</div>

<script>
document.querySelectorAll('.reset-note-btn').forEach(btn => {
    btn.addEventListener('click', function() {
        const input = this.closest('tr').querySelector('.note-input');
        if (input) {
            input.value = '0.00';
            // Optional: highlight input temporarily to show it changed
            input.style.backgroundColor = 'var(--warning-bg)';
            setTimeout(() => input.style.backgroundColor = '', 500);
        }
    });
});
</script>

<?php elseif (!$selectedId): ?>
<div class="empty-state">
  <div class="empty-icon">🧑‍🎓</div>
  <p>Sélectionnez un élève pour afficher et modifier ses notes.</p>
</div>
<?php endif; ?>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
