<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/functions.php';
redirectIfNotAssociation();

// tout les projets pour l'association
$stmt = $pdo->prepare("SELECT * FROM projet WHERE id_responsable_association = ? ORDER BY date_limite DESC");
$stmt->execute([$_SESSION['user_id']]);
$projects = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mes projets - HelpHub</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
</head>
<body>
<?php include __DIR__ . '/includes/header.php'; ?>    
    <div class="container mt-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2>Mes projets</h2>
            <a href="add_project.php" class="btn btn-primary">Ajouter un projet</a>
        </div>
        
        <?php if ($projects): ?>
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead class="table-light">
                        <tr>
                            <th>Titre</th>
                            <th>Date limite</th>
                            <th>Objectif</th>
                            <th>Collecté</th>
                            <th>Statut</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($projects as $project): ?>
                            <?php
                            $remaining = $project['montant_total_a_collecter'] - $project['montant_total_collecte'];
                            $status = '';
                            $status_class = '';
                            
                            if (date('Y-m-d') > $project['date_limite']) {
                                $status = 'Terminé';
                                $status_class = 'secondary';
                            } elseif ($remaining <= 0) {
                                $status = 'Objectif atteint';
                                $status_class = 'success';
                            } else {
                                $status = 'Actif';
                                $status_class = 'primary';
                            }
                            ?>
                            <tr>
                                <td><?= htmlspecialchars($project['titre']) ?></td>
                                <td><?= date('d/m/Y', strtotime($project['date_limite'])) ?></td>
                                <td><?= number_format($project['montant_total_a_collecter'], 2) ?> DT</td>
                                <td><?= number_format($project['montant_total_collecte'], 2) ?> DT</td>
                                <td><span class="badge bg-<?= $status_class ?>"><?= $status ?></span></td>
                                <td>
                                    <a href="project_details.php?id=<?= $project['id_projet'] ?>" class="btn btn-sm btn-info">Détails</a>
                                    <?php if ($project['montant_total_collecte'] == 0): ?>
                                        <a href="delete_project.php?id=<?= $project['id_projet'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Êtes-vous sûr de vouloir supprimer ce projet?')">Supprimer</a>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <div class="alert alert-info">
                Vous n'avez pas encore créé de projets. <a href="add_project.php">Ajoutez votre premier projet</a>.
            </div>
        <?php endif; ?>
    </div>

    <?php include __DIR__ . '/includes/footer.php'; ?>    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>