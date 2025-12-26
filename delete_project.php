<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/functions.php';
redirectIfNotAssociation();

if (!isset($_GET['id'])) {
    header("Location: association_projects.php");
    exit();
}

$project_id = $_GET['id'];

// Check if project belongs to this association and has no donations
$stmt = $pdo->prepare("SELECT * FROM projet WHERE id_projet = ? AND id_responsable_association = ? AND montant_total_collecte = 0");
$stmt->execute([$project_id, $_SESSION['user_id']]);
$project = $stmt->fetch();

if (!$project) {
    header("Location: association_projects.php");
    exit();
}

// Delete the project
$stmt = $pdo->prepare("DELETE FROM projet WHERE id_projet = ?");
$stmt->execute([$project_id]);

header("Location: association_projects.php?deleted=1");
exit();
?>