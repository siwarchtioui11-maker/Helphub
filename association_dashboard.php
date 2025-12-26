<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/functions.php';
redirectIfNotAssociation();

// info association 
$stmt = $pdo->prepare("SELECT * FROM responsable_association WHERE id_reponsable = ?");
$stmt->execute([$_SESSION['user_id']]);
$association = $stmt->fetch();

// NB projects 
$stmt = $pdo->prepare("SELECT COUNT(*) FROM projet WHERE id_responsable_association = ?");
$stmt->execute([$_SESSION['user_id']]);
$projects_count = $stmt->fetchColumn();

//  total collection
$stmt = $pdo->prepare("SELECT SUM(montant_total_collecte) FROM projet WHERE id_responsable_association = ?");
$stmt->execute([$_SESSION['user_id']]);
$total_collected = $stmt->fetchColumn() ?? 0;

// projects actifs
$stmt = $pdo->prepare("SELECT * FROM projet WHERE id_responsable_association = ? AND date_limite >= CURDATE() ORDER BY date_limite ASC LIMIT 3");
$stmt->execute([$_SESSION['user_id']]);
$active_projects = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tableau de bord Association - HelpHub</title>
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
                        <?php if ($association['logo']): ?>
                            <img src="data:image/jpeg;base64,<?= base64_encode($association['logo']) ?>" class="rounded-circle mb-3" width="150" height="150">
                        <?php else: ?>
                            <div class="bg-light rounded-circle d-flex align-items-center justify-content-center mb-3" style="width: 150px; height: 150px; margin: 0 auto;">
                                <span class="text-muted">Pas de logo</span>
                            </div>
                        <?php endif; ?>
                        <h4><?= htmlspecialchars($association['nom_association']) ?></h4>
                        <p class="text-muted"><?= htmlspecialchars($association['adresse_association']) ?></p>
                        <div class="d-flex justify-content-center mb-2">
                            <a href="edit_profile.php" class="btn btn-primary me-2">Modifier Profil</a>
                            <a href="add_project.php" class="btn btn-success">Ajouter Projet</a>
                        </div>
                    </div>
                </div>
                
                <div class="card mb-4">
                    <div class="card-header">
                        <h5>Statistiques</h5>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <h6 class="card-title">Projets créés</h6>
                            <p class="display-6"><?= $projects_count ?></p>
                        </div>
                        <div class="mb-3">
                            <h6 class="card-title">Total collecté</h6>
                            <p class="display-6"><?= number_format($total_collected, 2) ?> DT</p>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-md-8">
                <div class="card mb-4">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5>Mes projets actifs</h5>
                        <a href="association_projects.php" class="btn btn-sm btn-outline-primary">Voir tous</a>
                    </div>
                    <div class="card-body">
                        <?php if ($active_projects): ?>
                            <div class="table-responsive">
                                <table class="table table-hover">
                                    <thead>
                                        <tr>
                                            <th>Titre</th>
                                            <th>Date limite</th>
                                            <th>Objectif</th>
                                            <th>Collecté</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($active_projects as $project): ?>
                                            <tr>
                                                <td><?= htmlspecialchars($project['titre']) ?></td>
                                                <td><?= date('d/m/Y', strtotime($project['date_limite'])) ?></td>
                                                <td><?= number_format($project['montant_total_a_collecter'], 2) ?> DT</td>
                                                <td><?= number_format($project['montant_total_collecte'], 2) ?> DT</td>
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
                            <div class="alert alert-info">Aucun projet actif pour le moment</div>
                        <?php endif; ?>
                    </div>
                </div>
                
                <div class="card">
                    <div class="card-header">
                        <h5>Actions rapides</h5>
                    </div>
                    <div class="card-body">
                        <div class="d-grid gap-2">
                            <a href="add_project.php" class="btn btn-primary">Ajouter un nouveau projet</a>
                            <a href="association_projects.php" class="btn btn-secondary">Gérer mes projets</a>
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