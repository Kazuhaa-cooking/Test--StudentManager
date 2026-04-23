<?php
require_once __DIR__ . '/../config.php';
$pageTitle = $t['edit_subject'];
$errors = [];

$id = (int)($_GET['id'] ?? $_POST['id'] ?? 0);
if (!$id) redirect(url('index.php'));

$stmt = $conn->prepare("SELECT * FROM matiere WHERE CodeM = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$subject = $stmt->get_result()->fetch_assoc();
$stmt->close();
if (!$subject) redirect(url('index.php'));

$values = $subject;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $values['NomM']        = trim($_POST['NomM']        ?? '');
    $values['Coefficient'] = $_POST['Coefficient'] ?? '';
    $values['AnneeM']      = $_POST['AnneeM']      ?? '';
    $values['Filiere']     = $_POST['Filiere']     ?? '';

    if (!$values['NomM']) $errors[] = 'Le nom est obligatoire.';
    if ($values['Coefficient'] === '' || !is_numeric($values['Coefficient'])
        || (float)$values['Coefficient'] <= 0 || (float)$values['Coefficient'] > 20)
        $errors[] = 'Coefficient invalide (0.5 – 20).';
    if (!in_array($values['AnneeM'],  ANNEES))   $errors[] = 'Année invalide.';
    if (!in_array($values['Filiere'], FILIERES)) $errors[] = 'Filière invalide.';

    // Duplicate check (exclude self)
    if (empty($errors)) {
        $chk = $conn->prepare("SELECT CodeM FROM matiere WHERE NomM=? AND AnneeM=? AND Filiere=? AND CodeM != ?");
        $chk->bind_param("sssi", $values['NomM'], $values['AnneeM'], $values['Filiere'], $id);
        $chk->execute();
        if ($chk->get_result()->num_rows > 0)
            $errors[] = 'Une matière avec ce nom existe déjà pour cette filière et cette année.';
        $chk->close();
    }

    if (empty($errors)) {
        $coef = (float)$values['Coefficient'];
        $stmt = $conn->prepare("UPDATE matiere SET NomM=?, Coefficient=?, AnneeM=?, Filiere=? WHERE CodeM=?");
        $stmt->bind_param("sdssi", $values['NomM'], $coef, $values['AnneeM'], $values['Filiere'], $id);
        if ($stmt->execute()) {
            // Recalculate averages for all students with results in this subject
            $affected = $conn->query("SELECT DISTINCT Code FROM resultat WHERE CodeM = $id");
            while ($row = $affected->fetch_row()) {
                updateStudentAverage($conn, $row[0]);
            }
            $_SESSION['flash'] = ['type'=>'success','msg'=> $t['subject_updated']];
            redirect(url('index.php'));
        } else { $errors[] = $t['error']; }
        $stmt->close();
    }
}

require_once __DIR__ . '/../includes/header.php';
?>

<div class="page-header">
  <div>
    <h1 class="page-title">✏️ <?= e($t['edit_subject']) ?></h1>
    <p class="page-subtitle">#<?= $id ?> — <?= e($subject['NomM']) ?></p>
  </div>
  <a href="<?= url('index.php') ?>" class="btn btn-outline"><?= e($t['back']) ?></a>
</div>

<?php if ($errors): ?>
  <div class="alert alert-error">❌ <?= implode('<br>', array_map('e', $errors)) ?></div>
<?php endif; ?>

<div class="form-card">
  <form method="post" id="edit-subject-form" novalidate>
    <input type="hidden" name="id"    value="<?= $id ?>">
    <input type="hidden" name="lang"  value="<?= e($lang) ?>">
    <input type="hidden" name="theme" value="<?= e($theme) ?>">
    <div class="form-grid">
      <div class="form-group full">
        <label for="NomM"><?= e($t['subject_name']) ?> *</label>
        <input type="text" id="NomM" name="NomM" class="form-control"
               value="<?= e($values['NomM']) ?>" required>
      </div>
      <div class="form-group">
        <label for="Coefficient"><?= e($t['subject_coef']) ?> *</label>
        <input type="number" id="Coefficient" name="Coefficient" class="form-control"
               value="<?= e($values['Coefficient']) ?>" min="0.5" max="20" step="0.5" required>
      </div>
      <div class="form-group">
        <label for="AnneeM"><?= e($t['subject_year']) ?> *</label>
        <select id="AnneeM" name="AnneeM" class="form-control" required>
          <?php foreach (ANNEES as $a): ?>
            <option value="<?= e($a) ?>" <?= $values['AnneeM']===$a?'selected':'' ?>><?= e($a) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="form-group full">
        <label for="Filiere"><?= e($t['subject_field']) ?> *</label>
        <select id="Filiere" name="Filiere" class="form-control" required>
          <?php foreach (FILIERES as $f): ?>
            <option value="<?= e($f) ?>" <?= $values['Filiere']===$f?'selected':'' ?>><?= e($f) ?></option>
          <?php endforeach; ?>
        </select>
        <span class="form-hint">⚠️ Modifier la filière recalcule automatiquement les moyennes concernées.</span>
      </div>
    </div>
    <div class="form-actions">
      <button type="submit" class="btn btn-primary" id="btn-update-subject">💾 <?= e($t['save']) ?></button>
      <a href="<?= url('index.php') ?>" class="btn btn-outline"><?= e($t['cancel']) ?></a>
    </div>
  </form>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
