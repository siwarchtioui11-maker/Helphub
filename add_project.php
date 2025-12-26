<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/functions.php';
redirectIfNotAssociation();

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $titre = $_POST['titre'];
    $description = $_POST['description'];
    $date_limite = $_POST['date_limite'];
    $montant_total_a_collecter = floatval($_POST['montant_total_a_collecter']);
    
    // Validation
    if (empty($titre)) {
        $errors[] = "Le titre est requis";
    } elseif (strlen($titre) > 30) {
        $errors[] = "Le titre ne doit pas dépasser 30 caractères";
    }
    
    if (empty($description)) {
        $errors[] = "La description est requise";
    } elseif (strlen($description) > 200) {
        $errors[] = "La description ne doit pas dépasser 200 caractères";
    }
    
    if (empty($date_limite)) {
        $errors[] = "La date limite est requise";
    } elseif (strtotime($date_limite) < strtotime('today')) {
        $errors[] = "La date limite doit être dans le futur";
    }
    
    if ($montant_total_a_collecter <= 0) {
        $errors[] = "Le montant à collecter doit être positif";
    }
    
    if (empty($errors)) {
        $stmt = $pdo->prepare("INSERT INTO projet (titre, description, date_limite, montant_total_a_collecter, id_responsable_association) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$titre, $description, $date_limite, $montant_total_a_collecter, $_SESSION['user_id']]);
        
        header("Location: association_dashboard.php?project_added=1");
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajouter un projet - HelpHub</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
</head>
<body>
<?php include __DIR__ . '/includes/header.php'; ?>    
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">
                        <h3 class="text-center">Ajouter un nouveau projet</h3>
                    </div>
                    <div class="card-body">
                        <?php if (!empty($errors)): ?>
                            <div class="alert alert-danger">
                                <ul>
                                    <?php foreach ($errors as $error): ?>
                                        <li><?= $error ?></li>
                                    <?php endforeach; ?>
                                </ul>
                            </div>
                        <?php endif; ?>
                        
                        <form method="POST">
                            <div class="mb-3">
                                <label for="titre" class="form-label">Titre du projet</label>
                                <input type="text" class="form-control" id="titre" name="titre" required maxlength="30">
                            </div>
                            <div class="mb-3">
                                <label for="description" class="form-label">Description</label>
                                <textarea class="form-control" id="description" name="description" rows="5" required maxlength="200"></textarea>
                                <small class="text-muted">200 caractères maximum</small>
                            </div>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="date_limite" class="form-label">Date limite</label>
                                    <input type="date" class="form-control" id="date_limite" name="date_limite" required min="<?= date('Y-m-d') ?>">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="montant_total_a_collecter" class="form-label">Montant total à collecter (DT)</label>
                                    <input type="number" class="form-control" id="montant_total_a_collecter" name="montant_total_a_collecter" min="0.01" step="0.01" required>
                                </div>
                            </div>
                            <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                <a href="association_dashboard.php" class="btn btn-secondary me-md-2">Annuler</a>
                                <button type="submit" class="btn btn-primary">Ajouter le projet</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php include __DIR__ . '/includes/footer.php'; ?>    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>