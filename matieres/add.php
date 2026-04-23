<?php
require_once __DIR__ . '/../config.php';
$pageTitle = $t['add_subject'];
$errors = [];
$values = ['NomM'=>'','Coefficient'=>1,'AnneeM'=>ANNEES[1],'Filiere'=>FILIERES[0]];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $values['NomM']        = trim($_POST['NomM']        ?? '');
    $values['Coefficient'] = $_POST['Coefficient'] ?? '';
    $values['AnneeM']      = $_POST['AnneeM']      ?? '';
    $values['Filiere']     = $_POST['Filiere']     ?? '';

    if (!$values['NomM']) $errors[] = 'Le nom de la matière est obligatoire.';
    if ($values['Coefficient'] === '' || !is_numeric($values['Coefficient'])
        || (float)$values['Coefficient'] <= 0 || (float)$values['Coefficient'] > 20)
        $errors[] = 'Le coefficient doit être un nombre entre 0.5 et 20.';
    if (!in_array($values['AnneeM'],  ANNEES))   $errors[] = 'Année invalide.';
    if (!in_array($values['Filiere'], FILIERES)) $errors[] = 'Filière invalide.';

    // Check for duplicate (same name + filiere + year)
    if (empty($errors)) {
        $chk = $conn->prepare("SELECT CodeM FROM matiere WHERE NomM=? AND AnneeM=? AND Filiere=?");
        $chk->bind_param("sss", $values['NomM'], $values['AnneeM'], $values['Filiere']);
        $chk->execute();
        if ($chk->get_result()->num_rows > 0)
            $errors[] = 'Cette matière existe déjà pour cette filière et cette année.';
        $chk->close();
    }

    if (empty($errors)) {
        $coef = (float)$values['Coefficient'];
        $stmt = $conn->prepare("INSERT INTO matiere (NomM, Coefficient, AnneeM, Filiere) VALUES (?,?,?,?)");
        $stmt->bind_param("sdss", $values['NomM'], $coef, $values['AnneeM'], $values['Filiere']);
        if ($stmt->execute()) {
            $_SESSION['flash'] = ['type'=>'success','msg'=> $t['subject_added']];
            redirect(url('index.php'));
        } else { $errors[] = $t['error']; }
        $stmt->close();
    }
}

require_once __DIR__ . '/../includes/header.php';
?>

<div class="page-header">
  <div><h1 class="page-title">➕ <?= e($t['add_subject']) ?></h1></div>
  <a href="<?= url('index.php') ?>" class="btn btn-outline"><?= e($t['back']) ?></a>
</div>

<?php if ($errors): ?>
  <div class="alert alert-error">❌ <?= implode('<br>', array_map('e', $errors)) ?></div>
<?php endif; ?>

<div class="form-card">
  <form method="post" id="add-subject-form" novalidate>
    <input type="hidden" name="lang"  value="<?= e($lang) ?>">
    <input type="hidden" name="theme" value="<?= e($theme) ?>">
    <div class="form-grid">
      <div class="form-group full">
        <label for="NomM"><?= e($t['subject_name']) ?> *</label>
        <input type="text" id="NomM" name="NomM" class="form-control"
               value="<?= e($values['NomM']) ?>" required placeholder="Ex: Mathématiques">
      </div>
      <div class="form-group">
        <label for="Coefficient"><?= e($t['subject_coef']) ?> *</label>
        <input type="number" id="Coefficient" name="Coefficient" class="form-control"
               value="<?= e($values['Coefficient']) ?>" min="0.5" max="20" step="0.5" required>
        <span class="form-hint">Entre 0.5 et 20</span>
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
      </div>
    </div>
    <div class="form-actions">
      <button type="submit" class="btn btn-primary" id="btn-save-subject">💾 <?= e($t['save']) ?></button>
      <a href="<?= url('index.php') ?>" class="btn btn-outline"><?= e($t['cancel']) ?></a>
    </div>
  </form>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
