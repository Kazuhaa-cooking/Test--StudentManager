<?php
/**
 * GestiNotes — Database Setup Script
 * Run once at: http://localhost/gestion-notes/setup.php
 * Delete this file after successful setup.
 */

$host = '127.0.0.1:3308';
$user = 'root';
$pass = '';

// 1. Connect without selecting a DB
$conn = new mysqli($host, $user, $pass);
if ($conn->connect_error) {
    die('<div style="font-family:Nunito,sans-serif;padding:40px;background:#fff8e7;color:#c00">
        <h2>❌ Connexion échouée</h2>
        <p>' . htmlspecialchars($conn->connect_error) . '</p>
        <p>Vérifiez que MySQL est démarré dans XAMPP.</p>
    </div>');
}
$conn->set_charset("utf8mb4");

$log = [];
$ok  = true;

// 2. Create DB
$conn->query("CREATE DATABASE IF NOT EXISTS gestion_notes CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
$log[] = ['ok', 'Base de données <strong>gestion_notes</strong> créée (ou déjà existante).'];
$conn->select_db('gestion_notes');

// 3. Drop old tables (order matters for FK)
$conn->query("SET FOREIGN_KEY_CHECKS = 0");
$conn->query("DROP TABLE IF EXISTS resultat");
$conn->query("DROP TABLE IF EXISTS eleve");
$conn->query("DROP TABLE IF EXISTS matiere");
$conn->query("SET FOREIGN_KEY_CHECKS = 1");
$log[] = ['ok', 'Anciennes tables supprimées.'];

// 4. Create tables
$tables = [
    'eleve' => "CREATE TABLE eleve (
        Code      INT AUTO_INCREMENT PRIMARY KEY,
        Nom       VARCHAR(100) NOT NULL,
        Prenom    VARCHAR(100) NOT NULL,
        Date_nais DATE         NOT NULL,
        Sexe      ENUM('M','F') NOT NULL,
        Annee     VARCHAR(20)  NOT NULL,
        Filiere   VARCHAR(100) NOT NULL,
        Moyenne   DECIMAL(5,2) DEFAULT 0.00
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4",

    'matiere' => "CREATE TABLE matiere (
        CodeM       INT AUTO_INCREMENT PRIMARY KEY,
        NomM        VARCHAR(100)  NOT NULL,
        Coefficient DECIMAL(4,2)  NOT NULL DEFAULT 1.00,
        AnneeM      VARCHAR(20)   NOT NULL,
        Filiere     VARCHAR(100)  NOT NULL
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4",

    'resultat' => "CREATE TABLE resultat (
        Code  INT          NOT NULL,
        CodeM INT          NOT NULL,
        Note  DECIMAL(5,2) NOT NULL,
        PRIMARY KEY (Code, CodeM),
        CONSTRAINT fk_eleve   FOREIGN KEY (Code)  REFERENCES eleve(Code)   ON DELETE CASCADE ON UPDATE CASCADE,
        CONSTRAINT fk_matiere FOREIGN KEY (CodeM) REFERENCES matiere(CodeM) ON DELETE CASCADE ON UPDATE CASCADE
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4",
];

foreach ($tables as $name => $sql) {
    if ($conn->query($sql)) {
        $log[] = ['ok', "Table <strong>$name</strong> créée."];
    } else {
        $log[] = ['err', "Erreur table $name : " . $conn->error];
        $ok = false;
    }
}

// 5. Insert preloaded subjects
$subjects = [
    // Sciences Expérimentales
    ['Sciences Naturelles',   5.00, '2024-2025', 'Sciences Expérimentales'],
    ['Histoire-Géographie',   3.00, '2024-2025', 'Sciences Expérimentales'],
    ['Langue Arabe',          3.00, '2024-2025', 'Sciences Expérimentales'],
    ['Langue Anglaise',       2.00, '2024-2025', 'Sciences Expérimentales'],
    ['Mathématiques',         5.00, '2024-2025', 'Sciences Expérimentales'],
    ['EPS',                   1.00, '2024-2025', 'Sciences Expérimentales'],
    ['Philosophie',           2.00, '2024-2025', 'Sciences Expérimentales'],
    ['Religion Islam',        2.00, '2024-2025', 'Sciences Expérimentales'],
    ['Physique-Chimie',       5.00, '2024-2025', 'Sciences Expérimentales'],
    // Mathématiques
    ['Histoire-Géographie',   2.00, '2024-2025', 'Mathématiques'],
    ['Langue Arabe',          3.00, '2024-2025', 'Mathématiques'],
    ['Langue Anglaise',       2.00, '2024-2025', 'Mathématiques'],
    ['Mathématiques',         6.00, '2024-2025', 'Mathématiques'],
    ['EPS',                   1.00, '2024-2025', 'Mathématiques'],
    ['Philosophie',           2.00, '2024-2025', 'Mathématiques'],
    ['Religion Islam',        2.00, '2024-2025', 'Mathématiques'],
    ['Physique-Chimie',       5.00, '2024-2025', 'Mathématiques'],
    ['Sciences Naturelles',   2.00, '2024-2025', 'Mathématiques'],
    // Lettres et Philosophie
    ['Histoire-Géographie',   4.00, '2024-2025', 'Lettres et Philosophie'],
    ['Langue Arabe',          5.00, '2024-2025', 'Lettres et Philosophie'],
    ['Langue Anglaise',       3.00, '2024-2025', 'Lettres et Philosophie'],
    ['Mathématiques',         2.00, '2024-2025', 'Lettres et Philosophie'],
    ['EPS',                   1.00, '2024-2025', 'Lettres et Philosophie'],
    ['Philosophie',           5.00, '2024-2025', 'Lettres et Philosophie'],
    ['Religion Islam',        2.00, '2024-2025', 'Lettres et Philosophie'],
    // Gestion et Économie
    ['Histoire-Géographie',   3.00, '2024-2025', 'Gestion et Économie'],
    ['Langue Arabe',          3.00, '2024-2025', 'Gestion et Économie'],
    ['Langue Anglaise',       3.00, '2024-2025', 'Gestion et Économie'],
    ['Mathématiques',         4.00, '2024-2025', 'Gestion et Économie'],
    ['EPS',                   1.00, '2024-2025', 'Gestion et Économie'],
    ['Philosophie',           3.00, '2024-2025', 'Gestion et Économie'],
    ['Religion Islam',        2.00, '2024-2025', 'Gestion et Économie'],
    ['Sciences Économiques',  5.00, '2024-2025', 'Gestion et Économie'],
];

$stmt = $conn->prepare("INSERT INTO matiere (NomM, Coefficient, AnneeM, Filiere) VALUES (?,?,?,?)");
$insertedSubjects = 0;
foreach ($subjects as $s) {
    $stmt->bind_param("sdss", $s[0], $s[1], $s[2], $s[3]);
    if ($stmt->execute()) $insertedSubjects++;
}
$stmt->close();
$log[] = ['ok', "$insertedSubjects matières insérées."];

// 6. Insert sample students
$students = [
    ['Benali',    'Ahmed',   '2007-03-15', 'M', '2024-2025', 'Sciences Expérimentales'],
    ['Hadj',      'Fatima',  '2007-07-22', 'F', '2024-2025', 'Sciences Expérimentales'],
    ['Meziane',   'Karim',   '2006-11-08', 'M', '2024-2025', 'Mathématiques'],
    ['Amrani',    'Sara',    '2007-01-30', 'F', '2024-2025', 'Lettres et Philosophie'],
    ['Boukhelif', 'Mohamed', '2006-05-12', 'M', '2024-2025', 'Gestion et Économie'],
    ['Khelifi',   'Nour',    '2007-09-04', 'F', '2024-2025', 'Mathématiques'],
    ['Rahmani',   'Yasmine', '2007-02-18', 'F', '2024-2025', 'Sciences Expérimentales'],
];

$stmt = $conn->prepare("INSERT INTO eleve (Nom, Prenom, Date_nais, Sexe, Annee, Filiere) VALUES (?,?,?,?,?,?)");
$insertedStudents = 0;
foreach ($students as $s) {
    $stmt->bind_param("ssssss", $s[0], $s[1], $s[2], $s[3], $s[4], $s[5]);
    if ($stmt->execute()) $insertedStudents++;
}
$stmt->close();
$log[] = ['ok', "$insertedStudents élèves exemples insérés."];

$conn->close();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Setup — GestiNotes</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800&display=swap" rel="stylesheet">
  <style>
    *{box-sizing:border-box;margin:0;padding:0}
    body{font-family:'Nunito',sans-serif;background:#FFFDF5;color:#3A2800;min-height:100vh;display:flex;align-items:center;justify-content:center;padding:2rem}
    .card{background:#FFF8E7;border:1.5px solid #EDD98A;border-radius:20px;padding:2.5rem;max-width:580px;width:100%;box-shadow:0 8px 30px rgba(180,140,20,.12)}
    h1{font-size:1.8rem;font-weight:900;margin-bottom:0.4rem;color:#3A2800}
    .subtitle{color:#8A6A1A;font-size:0.9rem;margin-bottom:1.8rem}
    .log{list-style:none;margin-bottom:1.5rem}
    .log li{padding:0.5rem 0.8rem;border-radius:8px;margin-bottom:0.4rem;font-size:0.88rem;display:flex;align-items:center;gap:0.5rem}
    .log .ok{background:#EDF7E3;color:#3A7A10}
    .log .err{background:#FDECEA;color:#C0392B}
    .btn{display:inline-block;padding:0.75rem 1.8rem;background:#D4A43A;color:#fff;border-radius:10px;font-weight:800;font-size:1rem;text-decoration:none;transition:.2s}
    .btn:hover{background:#B8860B}
    .success{color:#3A7A10;font-weight:800;font-size:1.1rem;margin-bottom:1rem}
    .fail{color:#C0392B;font-weight:800;font-size:1.1rem;margin-bottom:1rem}
    .warn{background:#FFF4E0;border:1.5px solid #E8D58A;border-radius:10px;padding:1rem;font-size:0.85rem;color:#8A5A00;margin-top:1rem}
  </style>
</head>
<body>
<div class="card">
  <h1>🍯 GestiNotes — Setup</h1>
  <p class="subtitle">Installation de la base de données</p>

  <ul class="log">
    <?php foreach ($log as [$type, $msg]): ?>
      <li class="<?= $type ?>">
        <?= $type==='ok' ? '✅' : '❌' ?> <?= $msg ?>
      </li>
    <?php endforeach; ?>
  </ul>

  <?php if ($ok): ?>
    <p class="success">✅ Installation réussie !</p>
    <a href="index.php" class="btn">🚀 Ouvrir l'application →</a>
    <div class="warn">
      ⚠️ <strong>Sécurité :</strong> Supprimez le fichier <code>setup.php</code> après la première utilisation.
    </div>
  <?php else: ?>
    <p class="fail">❌ Des erreurs se sont produites. Vérifiez les détails ci-dessus.</p>
  <?php endif; ?>
</div>
</body>
</html>
