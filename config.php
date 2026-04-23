<?php
session_start();

// ── Database ──────────────────────────────────────
define('DB_HOST', '127.0.0.1');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'gestion_notes');
define('DB_PORT', 3308);
define('APP_NAME', 'GestiNotes');

$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME, DB_PORT);
if ($conn->connect_error) {
    die('<div style="font-family:Nunito,sans-serif;padding:40px;color:#c00;background:#fff8e7;">
        <h2>⚠️ Erreur de connexion à la base de données</h2>
        <p><strong>' . htmlspecialchars($conn->connect_error) . '</strong></p>
        <p>Vérifiez que MySQL est démarré dans XAMPP et que la base <code>gestion_notes</code> existe.</p>
        <p>Importez le fichier <code>database.sql</code> dans phpMyAdmin.</p>
    </div>');
}
$conn->set_charset("utf8mb4");

// ── Language ──────────────────────────────────────
if (isset($_GET['lang']) && in_array($_GET['lang'], ['fr', 'en'])) {
    $_SESSION['lang'] = $_GET['lang'];
}
if (!isset($_SESSION['lang'])) {
    $_SESSION['lang'] = 'fr';
}

// ── Theme ─────────────────────────────────────────
if (isset($_GET['theme']) && in_array($_GET['theme'], ['light', 'dark'])) {
    $_SESSION['theme'] = $_GET['theme'];
}
if (!isset($_SESSION['theme'])) {
    $_SESSION['theme'] = 'light';
}

$lang  = $_SESSION['lang'];
$theme = $_SESSION['theme'];

require_once __DIR__ . '/lang/' . $lang . '.php';

// ── Constants ─────────────────────────────────────
define('FILIERES', [
    'Sciences Expérimentales',
    'Mathématiques',
    'Lettres et Philosophie',
    'Gestion et Économie',
]);
define('ANNEES', ['2023-2024', '2024-2025', '2025-2026']);

// ── Helper Functions ──────────────────────────────

/**
 * Recalculate a student's weighted average from their results.
 */
function updateStudentAverage(mysqli $conn, int $studentCode): void {
    $stmt = $conn->prepare("
        UPDATE eleve
        SET Moyenne = (
            SELECT IFNULL(
                SUM(r.Note * m.Coefficient) / NULLIF(SUM(m.Coefficient), 0),
                0.00
            )
            FROM resultat r
            JOIN matiere m ON r.CodeM = m.CodeM
            WHERE r.Code = ?
        )
        WHERE Code = ?
    ");
    $stmt->bind_param("ii", $studentCode, $studentCode);
    $stmt->execute();
    $stmt->close();
}

/**
 * Initialize all subjects to 0.00 for a student based on their Filiere/Annee.
 */
function initializeStudentGrades(mysqli $conn, int $studentCode): void {
    $stmt = $conn->prepare("SELECT Filiere, Annee FROM eleve WHERE Code = ?");
    $stmt->bind_param("i", $studentCode);
    $stmt->execute();
    $stu = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    if ($stu) {
        // Insert 0 for all matching subjects that don't already have a grade
        $stmt = $conn->prepare("
            INSERT IGNORE INTO resultat (Code, CodeM, Note)
            SELECT ?, CodeM, 0.00
            FROM matiere
            WHERE Filiere = ? AND AnneeM = ?
        ");
        $stmt->bind_param("iss", $studentCode, $stu['Filiere'], $stu['Annee']);
        $stmt->execute();
        $stmt->close();
    }
}

/**
 * Redirect to a URL.
 */
function redirect(string $url): void {
    header("Location: $url");
    exit();
}

/**
 * Safely output HTML-escaped value.
 */
function e($value): string {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

/**
 * Build a URL preserving current lang & theme.
 */
function url(string $path, array $params = []): string {
    global $lang, $theme;
    $params = array_merge(['lang' => $lang, 'theme' => $theme], $params);
    return $path . '?' . http_build_query($params);
}

/**
 * Return the current page's directory name (for nav active state).
 */
function currentSection(): string {
    return basename(dirname($_SERVER['PHP_SELF']));
}

// Current page info
$currentSection = currentSection();
?>
