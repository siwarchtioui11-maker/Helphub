<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/functions.php';

$search = isset($_GET['search']) ? $_GET['search'] : '';
$where = "WHERE date_limite >= CURDATE() AND montant_total_collecte < montant_total_a_collecter";
$params = [];

if (!empty($search)) {
    $where .= " AND (titre LIKE ? OR description LIKE ?)";
    $params = array_fill(0, 2, "%$search%");
}

$stmt = $pdo->prepare("SELECT p.*, r.nom_association FROM projet p JOIN responsable_association r ON p.id_responsable_association = r.id_responsable $where ORDER BY date_limite ASC");
$stmt->execute($params);
$projects = $stmt->fetchAll();
?>


<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Projets à financer - HelpHub</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
</head>
<body>
<?php include __DIR__ . '/includes/header.php'; ?>    
    <div class="container mt-5">
        <div class="row mb-4">
            <div class="col-md-8 mx-auto">
                <form method="GET" class="d-flex">
                    <input type="text" name="search" class="form-control me-2" placeholder="Rechercher des projets..." value="<?= htmlspecialchars($search) ?>">
                    <button type="submit" class="btn btn-primary">Rechercher</button>
                    <?php if (!empty($search)): ?>
                        <a href="projects.php" class="btn btn-outline-secondary ms-2">Effacer</a>
                    <?php endif; ?>
                </form>
            </div>
        </div>
        
        <h2 class="mb-4">Projets à financer</h2>
        
        <?php if ($projects): ?>
            <div class="row">
                <?php foreach ($projects as $project): ?>
                    <div class="col-md-6 mb-4">
                        <div class="card h-100">
                            <div class="card-body">
                                <h5 class="card-title"><?= htmlspecialchars($project['titre']) ?></h5>
                                <h6 class="card-subtitle mb-2 text-muted"><?= htmlspecialchars($project['nom_association']) ?></h6>
                                <p class="card-text"><?= nl2br(htmlspecialchars(substr($project['description'], 0, 150) . (strlen($project['description']) > 150 ? '...' : ''))) ?></p>
                                
                                <div class="progress mb-3">
                                    <?php $percentage = ($project['montant_total_collecte'] / $project['montant_total_a_collecter']) * 100; ?>
                                    <div class="progress-bar" role="progressbar" style="width: <?= $percentage ?>%;" aria-valuenow="<?= $percentage ?>" aria-valuemin="0" aria-valuemax="100"><?= round($percentage) ?>%</div>
                                </div>
                                
                                <div class="d-flex justify-content-between mb-2">
                                    <span>Collecté: <?= number_format($project['montant_total_collecte'], 2) ?> DT</span>
                                    <span>Objectif: <?= number_format($project['montant_total_a_collecter'], 2) ?> DT</span>
                                </div>
                                
                                <div class="d-flex justify-content-between align-items-center">
                                    <small class="text-muted">Date limite: <?= date('d/m/Y', strtotime($project['date_limite'])) ?></small>
                                    <a href="project_details.php?id=<?= $project['id_projet'] ?>" class="btn btn-sm btn-primary">Voir détails</a>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="alert alert-info">
                <?= empty($search) ? 'Aucun projet disponible pour le moment' : 'Aucun projet trouvé pour votre recherche' ?>
            </div>
        <?php endif; ?>
    </div>

    <?php include __DIR__ . '/includes/footer.php'; ?>    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>