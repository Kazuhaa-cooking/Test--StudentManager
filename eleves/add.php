<?php
require_once __DIR__ . '/../config.php';
$pageTitle = $t['add_student'];
$errors = [];
$values = ['Nom'=>'','Prenom'=>'','Date_nais'=>'','Sexe'=>'M','Annee'=>ANNEES[1],'Filiere'=>FILIERES[0]];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $values['Nom']       = trim($_POST['Nom']      ?? '');
    $values['Prenom']    = trim($_POST['Prenom']   ?? '');
    $values['Date_nais'] = trim($_POST['Date_nais']?? '');
    $values['Sexe']      = $_POST['Sexe']      ?? 'M';
    $values['Annee']     = $_POST['Annee']     ?? '';
    $values['Filiere']   = $_POST['Filiere']   ?? '';

    // Validation
    if (!$values['Nom'])       $errors[] = 'Le nom est obligatoire.';
    if (!$values['Prenom'])    $errors[] = 'Le prénom est obligatoire.';
    if (!$values['Date_nais']) $errors[] = 'La date de naissance est obligatoire.';
    elseif (strtotime($values['Date_nais']) > time()) $errors[] = 'La date de naissance ne peut pas être dans le futur.';
    if (!in_array($values['Sexe'],    ['M','F']))  $errors[] = 'Sexe invalide.';
    if (!in_array($values['Annee'],   ANNEES))     $errors[] = 'Année scolaire invalide.';
    if (!in_array($values['Filiere'], FILIERES))   $errors[] = 'Filière invalide.';

    if (empty($errors)) {
        $stmt = $conn->prepare(
            "INSERT INTO eleve (Nom, Prenom, Date_nais, Sexe, Annee, Filiere, Moyenne)
             VALUES (?, ?, ?, ?, ?, ?, 0.00)"
        );
        $stmt->bind_param("ssssss",
            $values['Nom'], $values['Prenom'], $values['Date_nais'],
            $values['Sexe'], $values['Annee'], $values['Filiere']
        );
        if ($stmt->execute()) {
            $newId = $stmt->insert_id;
            initializeStudentGrades($conn, $newId);
            updateStudentAverage($conn, $newId);
            $_SESSION['flash'] = ['type'=>'success','msg'=> $t['student_added']];
            redirect(url('index.php'));
        } else {
            $errors[] = $t['error'];
        }
        $stmt->close();
    }
}

require_once __DIR__ . '/../includes/header.php';
?>

<div class="page-header">
  <div>
    <h1 class="page-title">➕ <?= e($t['add_student']) ?></h1>
  </div>
  <a href="<?= url('index.php') ?>" class="btn btn-outline"><?= e($t['back']) ?></a>
</div>

<?php if ($errors): ?>
  <div class="alert alert-error">❌ <?= implode('<br>', array_map('e', $errors)) ?></div>
<?php endif; ?>

<div class="form-card">
  <form method="post" id="add-student-form" novalidate>
    <input type="hidden" name="lang"  value="<?= e($lang) ?>">
    <input type="hidden" name="theme" value="<?= e($theme) ?>">
    <div class="form-grid">
      <div class="form-group">
        <label for="Nom"><?= e($t['student_name']) ?> *</label>
        <input type="text" id="Nom" name="Nom" class="form-control"
               value="<?= e($values['Nom']) ?>" required placeholder="Ex: Benali">
      </div>
      <div class="form-group">
        <label for="Prenom"><?= e($t['student_fname']) ?> *</label>
        <input type="text" id="Prenom" name="Prenom" class="form-control"
               value="<?= e($values['Prenom']) ?>" required placeholder="Ex: Ahmed">
      </div>
      <div class="form-group">
        <label for="Date_nais"><?= e($t['student_dob']) ?> *</label>
        <input type="date" id="Date_nais" name="Date_nais" class="form-control"
               value="<?= e($values['Date_nais']) ?>"
               max="<?= date('Y-m-d') ?>" required>
      </div>
      <div class="form-group">
        <label for="Sexe"><?= e($t['student_sex']) ?> *</label>
        <select id="Sexe" name="Sexe" class="form-control" required>
          <option value="M" <?= $values['Sexe']==='M'?'selected':'' ?>><?= e($t['sex_male']) ?></option>
          <option value="F" <?= $values['Sexe']==='F'?'selected':'' ?>><?= e($t['sex_female']) ?></option>
        </select>
      </div>
      <div class="form-group">
        <label for="Annee"><?= e($t['student_year']) ?> *</label>
        <select id="Annee" name="Annee" class="form-control" required>
          <?php foreach (ANNEES as $a): ?>
            <option value="<?= e($a) ?>" <?= $values['Annee']===$a?'selected':'' ?>><?= e($a) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="form-group">
        <label for="Filiere"><?= e($t['student_field']) ?> *</label>
        <select id="Filiere" name="Filiere" class="form-control" required>
          <?php foreach (FILIERES as $f): ?>
            <option value="<?= e($f) ?>" <?= $values['Filiere']===$f?'selected':'' ?>><?= e($f) ?></option>
          <?php endforeach; ?>
        </select>
        <span class="form-hint">💡 Les matières disponibles dépendent de la filière choisie.</span>
      </div>
    </div>
    <div class="form-actions">
      <button type="submit" class="btn btn-primary" id="btn-save-student">💾 <?= e($t['save']) ?></button>
      <a href="<?= url('index.php') ?>" class="btn btn-outline"><?= e($t['cancel']) ?></a>
    </div>
  </form>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
