<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $pseudo = $_POST['pseudo'];
    $password = $_POST['password'];
    
    // Check association
    $stmt = $pdo->prepare("SELECT * FROM responsable_association WHERE pseudo = ?");
    $stmt->execute([$pseudo]);
    $association = $stmt->fetch();
    
    if ($association && $association['pwrd'] === $password) {
        $_SESSION['user_id'] = $association['id_reponsable'];
        $_SESSION['user_type'] = 'association';
        $_SESSION['pseudo'] = $association['pseudo'];
        header("Location: association_dashboard.php");
        exit();
    }
    
    // Check donateur
    $stmt = $pdo->prepare("SELECT * FROM donateur WHERE pseudo = ?");
    $stmt->execute([$pseudo]);
    $donateur = $stmt->fetch();
    
    if ($donateur && $donateur['pwrd'] === $password) {
        $_SESSION['user_id'] = $donateur['id_donateur'];
        $_SESSION['user_type'] = 'donateur';
        $_SESSION['pseudo'] = $donateur['pseudo'];
        header("Location: donateur_dashboard.php");
        exit();
    }
    
    $error = "Pseudo ou mot de passe incorrect";
}

?>


<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion - HelpHub</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
</head>
<body>
<?php include __DIR__ . '/includes/header.php'; ?>    
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        <h3 class="text-center">Connexion</h3>
                    </div>
                    <div class="card-body">
                        <?php if (isset($error)): ?>
                            <div class="alert alert-danger"><?= $error ?></div>
                        <?php endif; ?>
                        
                        <form method="POST">
                            <div class="mb-3">
                                <label for="pseudo" class="form-label">Pseudo</label>
                                <input type="text" class="form-control" id="pseudo" name="pseudo" required>
                            </div>
                            <div class="mb-3">
                                <label for="password" class="form-label">Mot de passe</label>
                                <input type="password" class="form-control" id="password" name="password" required>
                            </div>
                            <div class="d-grid">
                                <button type="submit" class="btn btn-primary">Se connecter</button>
                            </div>
                        </form>
                        
                        <div class="mt-3 text-center">
                            <p>Pas encore de compte? <a href="register_donateur.php">S'inscrire comme donateur</a> ou <a href="register_association.php">S'inscrire comme association</a></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php include __DIR__ . '/includes/footer.php'; ?>    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>