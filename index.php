<?php

require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/functions.php';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HelpHub - Plateforme de Dons</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
</head>
<body>
<?php include __DIR__ . '/includes/header.php'; ?>    
    <div class="container mt-5">
        <div class="row">
            <div class="col-md-8 mx-auto text-center">
                <h1 class="display-4">Bienvenue sur HelpHub</h1>
                <p class="lead">Plateforme de dons pour les projets caritatifs</p>
                
                <?php if (!isLoggedIn()): ?>
                    <div class="d-grid gap-2 d-sm-flex justify-content-sm-center mt-4">
                        <a href="register_donateur.php" class="btn btn-primary btn-lg px-4 gap-3">S'inscrire comme Donateur</a>
                        <a href="register_association.php" class="btn btn-success btn-lg px-4">S'inscrire comme Association</a>
                    </div>
                    <div class="mt-3">
                        <p>Déjà membre? <a href="login.php">Connectez-vous</a></p>
                    </div>
                <?php else: ?>
                    <div class="mt-5">
                        <?php if (isAssociation()): ?>
                            <a href="association_dashboard.php" class="btn btn-primary btn-lg">Tableau de bord Association</a>
                        <?php else: ?>
                            <a href="donateur_dashboard.php" class="btn btn-primary btn-lg">Tableau de bord Donateur</a>
                        <?php endif; ?>
                        <a href="projects.php" class="btn btn-secondary btn-lg ms-3">Voir tous les projets</a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <?php include __DIR__ . '/includes/footer.php'; ?>        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>