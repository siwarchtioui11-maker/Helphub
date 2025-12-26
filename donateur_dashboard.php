<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/functions.php';
redirectIfNotDonateur();

// Get donateur info
$stmt = $pdo->prepare("SELECT * FROM donateur WHERE id_donateur = ?");
$stmt->execute([$_SESSION['user_id']]);
$donateur = $stmt->fetch();

// Get total donations
$stmt = $pdo->prepare("SELECT SUM(montant_participation) FROM donateur_projet WHERE id_donateur = ?");
$stmt->execute([$_SESSION['user_id']]);
$total_donations = $stmt->fetchColumn() ?? 0;

// Get projects count
$stmt = $pdo->prepare("SELECT COUNT(DISTINCT id_projet) FROM donateur_projet WHERE id_donateur = ?");
$stmt->execute([$_SESSION['user_id']]);
$projects_count = $stmt->fetchColumn();

// Get recent donations
$stmt = $pdo->prepare("SELECT dp.*, p.titre FROM donateur_projet dp JOIN projet p ON dp.id_projet = p.id_projet WHERE dp.id_donateur = ? ORDER BY dp.date_participation DESC LIMIT 3");
$stmt->execute([$_SESSION['user_id']]);
$recent_donations = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tableau de bord Donateur - HelpHub</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
</head>
<body>
<?php include __DIR__ . '/includes/header.php'; ?>    
    <div class="container mt-5">
        <div class="row">
            <div class="col-md-4">
                <div class="card mb-4">
                    <div class="card-body text-center">
                        <div class="bg-light rounded-circle d-flex align-items-center justify-content-center mb-3" style="width: 150px; height: 150px; margin: 0 auto;">
                            <span class="display-4"><?= strtoupper(substr($donateur['prenom'], 0, 1)) . strtoupper(substr($donateur['nom'], 0, 1)) ?></span>
                        </div>
                        <h4><?= htmlspecialchars($donateur['prenom'] . ' ' . $donateur['nom']) ?></h4>
                        <p class="text-muted"><?= htmlspecialchars($donateur['email']) ?></p>
                        <div class="d-flex justify-content-center mb-2">
                            <a href="edit_profile.php" class="btn btn-primary me-2">Modifier Profil</a>
                            <a href="projects.php" class="btn btn-success">Voir Projets</a>
                        </div>
                    </div>
                </div>
                
                <div class="card mb-4">
                    <div class="card-header">
                        <h5>Statistiques</h5>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <h6 class="card-title">Total donné</h6>
                            <p class="display-6"><?= number_format($total_donations, 2) ?> DT</p>
                        </div>
                        <div class="mb-3">
                            <h6 class="card-title">Projets soutenus</h6>
                            <p class="display-6"><?= $projects_count ?></p>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-md-8">
                <div class="card mb-4">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5>Mes dons récents</h5>
                        <a href="donateur_donations.php" class="btn btn-sm btn-outline-primary">Voir tous</a>
                    </div>
                    <div class="card-body">
                        <?php if ($recent_donations): ?>
                            <div class="table-responsive">
                                <table class="table table-hover">
                                    <thead>
                                        <tr>
                                            <th>Projet</th>
                                            <th>Montant</th>
                                            <th>Date</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($recent_donations as $donation): ?>
                                            <tr>
                                                <td><?= htmlspecialchars($donation['titre']) ?></td>
                                                <td><?= number_format($donation['montant_participation'], 2) ?> DT</td>
                                                <td><?= date('d/m/Y H:i', strtotime($donation['date_participation'])) ?></td>
                                                <td>
                                                    <a href="project_details.php?id=<?= $donation['id_projet'] ?>" class="btn btn-sm btn-info">Voir projet</a>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php else: ?>
                            <div class="alert alert-info">Vous n'avez pas encore fait de dons</div>
                            <div class="text-center">
                                <a href="projects.php" class="btn btn-primary">Faire un don maintenant</a>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
                
                <div class="card">
                    <div class="card-header">
                        <h5>Actions rapides</h5>
                    </div>
                    <div class="card-body">
                        <div class="d-grid gap-2">
                            <a href="projects.php" class="btn btn-primary">Voir les projets à financer</a>
                            <a href="donateur_donations.php" class="btn btn-secondary">Voir l'historique de mes dons</a>
                            <a href="edit_profile.php" class="btn btn-outline-primary">Modifier mon profil</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php include __DIR__ . '/includes/footer.php'; ?>    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>