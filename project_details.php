<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/functions.php';

if (!isset($_GET['id'])) {
    header("Location: projects.php");
    exit();
}

$project_id = $_GET['id'];

// Get project details
$stmt = $pdo->prepare("SELECT p.*, r.nom_association, r.adresse_association FROM projet p JOIN responsable_association r ON p.id_responsable_association = r.id_reponsable WHERE p.id_projet = ?");
$stmt->execute([$project_id]);
$project = $stmt->fetch();

if (!$project) {
    header("Location: projects.php");
    exit();
}

// Get donations for this project
$stmt = $pdo->prepare("SELECT dp.*, d.nom, d.prenom FROM donateur_projet dp JOIN donateur d ON dp.id_donateur = d.id_donateur WHERE dp.id_projet = ? ORDER BY dp.date_participation DESC");
$stmt->execute([$project_id]);
$donations = $stmt->fetchAll();

$remaining = $project['montant_total_a_collecter'] - $project['montant_total_collecte'];
$percentage = ($project['montant_total_collecte'] / $project['montant_total_a_collecter']) * 100;

// Handle donation form
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isDonateur() && $remaining > 0) {
    $amount = floatval($_POST['amount']);
    
    if ($amount > 0 && $amount <= $remaining) {
        try {
            $pdo->beginTransaction();
            
            // Add donation
            $stmt = $pdo->prepare("INSERT INTO donateur_projet (id_projet, id_donateur, montant_participation) VALUES (?, ?, ?)");
            $stmt->execute([$project_id, $_SESSION['user_id'], $amount]);
            
            // Update project collected amount
            $stmt = $pdo->prepare("UPDATE projet SET montant_total_collecte = montant_total_collecte + ? WHERE id_projet = ?");
            $stmt->execute([$amount, $project_id]);
            
            $pdo->commit();
            
            header("Location: project_details.php?id=$project_id&donation_success=1");
            exit();
        } catch (Exception $e) {
            $pdo->rollBack();
            $error = "Une erreur est survenue lors de votre don. Veuillez réessayer.";
        }
    } else {
        $error = "Le montant doit être entre 0.01 et " . number_format($remaining, 2) . " DT";
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($project['titre']) ?> - HelpHub</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
</head>
<body>
<?php include __DIR__ . '/includes/header.php'; ?>    
    <div class="container mt-5">
        <?php if (isset($_GET['donation_success'])): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                Merci pour votre don! Votre participation a été enregistrée avec succès.
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php elseif (isset($error)): ?>
            <div class="alert alert-danger"><?= $error ?></div>
        <?php endif; ?>
        
        <div class="row">
            <div class="col-md-8">
                <div class="card mb-4">
                    <div class="card-body">
                        <h2 class="card-title"><?= htmlspecialchars($project['titre']) ?></h2>
                        <h5 class="card-subtitle mb-3 text-muted"><?= htmlspecialchars($project['nom_association']) ?></h5>
                        
                        <div class="progress mb-3">
                            <div class="progress-bar" role="progressbar" style="width: <?= $percentage ?>%;" aria-valuenow="<?= $percentage ?>" aria-valuemin="0" aria-valuemax="100"><?= round($percentage) ?>%</div>
                        </div>
                        
                        <div class="d-flex justify-content-between mb-4">
                            <div class="text-center">
                                <h5><?= number_format($project['montant_total_collecte'], 2) ?> DT</h5>
                                <small>Collecté</small>
                            </div>
                            <div class="text-center">
                                <h5><?= number_format($remaining, 2) ?> DT</h5>
                                <small>Restant</small>
                            </div>
                            <div class="text-center">
                                <h5><?= number_format($project['montant_total_a_collecter'], 2) ?> DT</h5>
                                <small>Objectif</small>
                            </div>
                            <div class="text-center">
                                <h5><?= date('d/m/Y', strtotime($project['date_limite'])) ?></h5>
                                <small>Date limite</small>
                            </div>
                        </div>
                        
                        <h4 class="mt-4 mb-3">Description du projet</h4>
                        <p class="card-text"><?= nl2br(htmlspecialchars($project['description'])) ?></p>
                        
                        <h4 class="mt-4 mb-3">Association</h4>
                        <p><?= htmlspecialchars($project['adresse_association']) ?></p>
                    </div>
                </div>
                
                <?php if ($donations): ?>
                    <div class="card">
                        <div class="card-header">
                            <h4>Derniers donateurs</h4>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table">
                                    <thead>
                                        <tr>
                                            <th>Donateur</th>
                                            <th>Montant</th>
                                            <th>Date</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($donations as $donation): ?>
                                            <tr>
                                                <td><?= htmlspecialchars($donation['prenom'] . ' ' . htmlspecialchars($donation['nom'])) ?></td>
                                                <td><?= number_format($donation['montant_participation'], 2) ?> DT</td>
                                                <td><?= date('d/m/Y H:i', strtotime($donation['date_participation'])) ?></td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
            
            <div class="col-md-4">
                <?php if (date('Y-m-d') <= $project['date_limite'] && $remaining > 0): ?>
                    <div class="card mb-4">
                        <div class="card-header">
                            <h4>Participer à ce projet</h4>
                        </div>
                        <div class="card-body">
                            <?php if (isDonateur()): ?>
                                <form method="POST">
                                    <div class="mb-3">
                                        <label for="amount" class="form-label">Montant (DT)</label>
                                        <input type="number" class="form-control" id="amount" name="amount" min="0.01" max="<?= $remaining ?>" step="0.01" required>
                                        <small class="text-muted">Montant maximum: <?= number_format($remaining, 2) ?> DT</small>
                                    </div>
                                    <div class="d-grid">
                                        <button type="submit" class="btn btn-primary">Faire un don</button>
                                    </div>
                                </form>
                            <?php elseif (isLoggedIn()): ?>
                                <div class="alert alert-warning">Seuls les donateurs peuvent participer aux projets.</div>
                            <?php else: ?>
                                <div class="alert alert-info">
                                    <p>Vous devez être connecté en tant que donateur pour participer à ce projet.</p>
                                    <div class="d-grid gap-2">
                                        <a href="login.php" class="btn btn-primary">Se connecter</a>
                                        <a href="register_donateur.php" class="btn btn-outline-primary">S'inscrire comme donateur</a>
                                    </div>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endif; ?>
                
                <div class="card">
                    <div class="card-header">
                        <h4>Statut du projet</h4>
                    </div>
                    <div class="card-body">
                        <?php if (date('Y-m-d') > $project['date_limite']): ?>
                            <div class="alert alert-secondary">
                                Ce projet a atteint sa date limite le <?= date('d/m/Y', strtotime($project['date_limite'])) ?>.
                            </div>
                        <?php elseif ($remaining <= 0): ?>
                            <div class="alert alert-success">
                                Ce projet a atteint son objectif de collecte!
                            </div>
                        <?php else: ?>
                            <div class="alert alert-info">
                                Ce projet est toujours actif jusqu'au <?= date('d/m/Y', strtotime($project['date_limite'])) ?>.
                            </div>
                        <?php endif; ?>
                        
                        <div class="text-center mt-3">
                            <a href="projects.php" class="btn btn-outline-primary">Voir d'autres projets</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php include __DIR__ . '/includes/footer.php'; ?>    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>