<?php
require_once __DIR__ . '/../config.php';
$pageTitle = $t['delete_student'];

$id = (int)($_GET['id'] ?? 0);
if (!$id) redirect(url('index.php'));

$stmt = $conn->prepare("SELECT * FROM eleve WHERE Code = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$student = $stmt->get_result()->fetch_assoc();
$stmt->close();
if (!$student) redirect(url('index.php'));

// Count their results
$countStmt = $conn->prepare("SELECT COUNT(*) FROM resultat WHERE Code = ?");
$countStmt->bind_param("i", $id);
$countStmt->execute();
$resultCount = $countStmt->get_result()->fetch_row()[0];
$countStmt->close();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['confirm'])) {
    $stmt = $conn->prepare("DELETE FROM eleve WHERE Code = ?");
    $stmt->bind_param("i", $id);
    if ($stmt->execute()) {
        $_SESSION['flash'] = ['type'=>'success', 'msg'=> $t['student_deleted']];
    } else {
        $_SESSION['flash'] = ['type'=>'error', 'msg'=> $t['error']];
    }
    $stmt->close();
    redirect(url('index.php'));
}

require_once __DIR__ . '/../includes/header.php';
?>

<div class="page-header">
  <div>
    <h1 class="page-title">🗑 <?= e($t['delete_student']) ?></h1>
  </div>
  <a href="<?= url('index.php') ?>" class="btn btn-outline"><?= e($t['back']) ?></a>
</div>

<div class="card delete-card" style="margin:0 auto">
  <div class="delete-icon">🗑</div>
  <h2><?= e($t['confirm_delete']) ?></h2>
  <p><?= e($t['delete_student_confirm']) ?></p>

  <div class="card card-honey" style="text-align:left;margin-bottom:1.5rem">
    <strong><?= e($student['Prenom'] . ' ' . $student['Nom']) ?></strong><br>
    <small style="color:var(--text-muted)">
      #<?= $id ?> &nbsp;·&nbsp; <?= e($student['Filiere']) ?> &nbsp;·&nbsp; <?= e($student['Annee']) ?><br>
      <?= $resultCount ?> note(s) associée(s) seront supprimées.
    </small>
  </div>

  <form method="post" class="delete-actions">
    <input type="hidden" name="lang"  value="<?= e($lang) ?>">
    <input type="hidden" name="theme" value="<?= e($theme) ?>">
    <button type="submit" name="confirm" value="1" class="btn btn-danger" id="btn-confirm-delete">
      🗑 <?= e($t['yes_delete']) ?>
    </button>
    <a href="<?= url('index.php') ?>" class="btn btn-outline"><?= e($t['no_cancel']) ?></a>
  </form>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
