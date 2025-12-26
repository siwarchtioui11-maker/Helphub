<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/functions.php';
redirectIfNotLoggedIn();

$errors = [];
$success = false;

if (isAssociation()) {
    $stmt = $pdo->prepare("SELECT * FROM responsable_association WHERE id_reponsable = ?");
    $stmt->execute([$_SESSION['user_id']]);
    $user = $stmt->fetch();
    $user_type = 'association';
} else {
    $stmt = $pdo->prepare("SELECT * FROM donateur WHERE id_donateur = ?");
    $stmt->execute([$_SESSION['user_id']]);
    $user = $stmt->fetch();
    $user_type = 'donateur';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = $_POST['nom'];
    $prenom = $_POST['prenom'];
    $email = $_POST['email'];
    $current_password = $_POST['current_password'];
    $new_password = $_POST['new_password'];
    $confirm_password = $_POST['confirm_password'];
    
    // Basic validation
    if (empty($nom) || empty($prenom) || empty($email)) {
        $errors[] = "Tous les champs sont obligatoires";
    }
    
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "L'email n'est pas valide";
    }
    
    // Check if email already exists (excluding current user)
    if ($user_type === 'association') {
        $stmt = $pdo->prepare("SELECT * FROM responsable_association WHERE email = ? AND id_reponsable != ?");
    } else {
        $stmt = $pdo->prepare("SELECT * FROM donateur WHERE email = ? AND id_donateur != ?");
    }
    $stmt->execute([$email, $_SESSION['user_id']]);
    if ($stmt->fetch()) {
        $errors[] = "Cet email est déjà utilisé par un autre compte";
    }
    
    // Password change logic
    $password_changed = false;
    if (!empty($current_password)) {
        if ($current_password !== $user['pwrd']) {
            $errors[] = "Le mot de passe actuel est incorrect";
        } elseif (!validatePassword($new_password)) {
            $errors[] = "Le nouveau mot de passe doit contenir au moins 8 caractères (lettres ou chiffres) et se terminer par $ ou #";
        } elseif ($new_password !== $confirm_password) {
            $errors[] = "Les nouveaux mots de passe ne correspondent pas";
        } else {
            $password_changed = true;
        }
    }
    
    if (empty($errors)) {
        if ($user_type === 'association') {
            $stmt = $pdo->prepare("UPDATE responsable_association SET nom = ?, prenom = ?, email = ?" . ($password_changed ? ", pwrd = ?" : "") . " WHERE id_reponsable = ?");
            $params = [$nom, $prenom, $email];
            if ($password_changed) {
                $params[] = $new_password;
            }
            $params[] = $_SESSION['user_id'];
            $stmt->execute($params);
        } else {
            $stmt = $pdo->prepare("UPDATE donateur SET nom = ?, prenom = ?, email = ?" . ($password_changed ? ", pwrd = ?" : "") . " WHERE id_donateur = ?");
            $params = [$nom, $prenom, $email];
            if ($password_changed) {
                $params[] = $new_password;
            }
            $params[] = $_SESSION['user_id'];
            $stmt->execute($params);
        }
        
        $success = true;
        
        // Refresh user data
        if ($user_type === 'association') {
            $stmt = $pdo->prepare("SELECT * FROM responsable_association WHERE id_reponsable = ?");
        } else {
            $stmt = $pdo->prepare("SELECT * FROM donateur WHERE id_donateur = ?");
        }
        $stmt->execute([$_SESSION['user_id']]);
        $user = $stmt->fetch();
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier mon profil - HelpHub</title>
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
                        <h3 class="text-center">Modifier mon profil</h3>
                    </div>
                    <div class="card-body">
                        <?php if ($success): ?>
                            <div class="alert alert-success">Votre profil a été mis à jour avec succès!</div>
                        <?php endif; ?>
                        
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
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="nom" class="form-label">Nom</label>
                                    <input type="text" class="form-control" id="nom" name="nom" value="<?= htmlspecialchars($user['nom']) ?>" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="prenom" class="form-label">Prénom</label>
                                    <input type="text" class="form-control" id="prenom" name="prenom" value="<?= htmlspecialchars($user['prenom']) ?>" required>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label for="email" class="form-label">Email</label>
                                <input type="email" class="form-control" id="email" name="email" value="<?= htmlspecialchars($user['email']) ?>" required>
                            </div>
                            
                            <hr class="my-4">
                            
                            <h5 class="mb-3">Changer le mot de passe</h5>
                            <div class="mb-3">
                                <label for="current_password" class="form-label">Mot de passe actuel</label>
                                <input type="password" class="form-control" id="current_password" name="current_password">
                                <small class="text-muted">Laissez vide pour ne pas changer</small>
                            </div>
                            <div class="mb-3">
                                <label for="new_password" class="form-label">Nouveau mot de passe</label>
                                <input type="password" class="form-control" id="new_password" name="new_password" pattern="[A-Za-z0-9]{7,}[#$]">
                                <small class="text-muted">Au moins 8 caractères (lettres/chiffres) se terminant par $ ou #</small>
                            </div>
                            <div class="mb-3">
                                <label for="confirm_password" class="form-label">Confirmer le nouveau mot de passe</label>
                                <input type="password" class="form-control" id="confirm_password" name="confirm_password">
                            </div>
                            
                            <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                <a href="<?= isAssociation() ? 'association_dashboard.php' : 'donateur_dashboard.php' ?>" class="btn btn-secondary me-md-2">Annuler</a>
                                <button type="submit" class="btn btn-primary">Enregistrer les modifications</button>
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