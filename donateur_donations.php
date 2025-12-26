<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/functions.php';
redirectIfNotDonateur();

// Get all donations for this donateur
$stmt = $pdo->prepare("SELECT dp.*, p.titre, p.description, r.nom_association 
                       FROM donateur_projet dp 
                       JOIN projet p ON dp.id_projet = p.id_projet 
                       JOIN responsable_association r ON p.id_responsable_association = r.id_reponsable 
                       WHERE dp.id_donateur = ? 
                       ORDER BY dp.date_participation DESC");
$stmt->execute([$_SESSION['user_id']]);
$donations = $stmt->fetchAll();

// Get total donations
$stmt = $pdo->prepare("SELECT SUM(montant_participation) FROM donateur_projet WHERE id_donateur = ?");
$stmt->execute([$_SESSION['user_id']]);
$total_donations = $stmt->fetchColumn() ?? 0;
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mes dons - HelpHub</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
</head>
<body>
<?php include __DIR__ . '/includes/header.php'; ?>    
    <div class="container mt-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2>Historique de mes dons</h2>
            <div class="alert alert-success mb-0">
                Total donné: <strong><?= number_format($total_donations, 2) ?> DT</strong>
            </div>
        </div>
        
        <?php if ($donations): ?>
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead class="table-light">
                        <tr>
                            <th>Date</th>
                            <th>Projet</th>
                            <th>Association</th>
                            <th>Montant</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($donations as $donation): ?>
                            <tr>
                                <td><?= date('d/m/Y H:i', strtotime($donation['date_participation'])) ?></td>
                                <td><?= htmlspecialchars($donation['titre']) ?></td>
                                <td><?= htmlspecialchars($donation['nom_association']) ?></td>
                                <td><?= number_format($donation['montant_participation'], 2) ?> DT</td>
                                <td>
                                    <a href="project_details.php?id=<?= $donation['id_projet'] ?>" class="btn btn-sm btn-info">Voir projet</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <div class="alert alert-info">
                Vous n'avez pas encore fait de dons. <a href="projects.php">Découvrez les projets à financer</a>.
            </div>
        <?php endif; ?>
    </div>

    <?php include __DIR__ . '/includes/footer.php'; ?>    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>