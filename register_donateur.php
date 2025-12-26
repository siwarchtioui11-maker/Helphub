<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/functions.php';


$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = $_POST['nom'];
    $prenom = $_POST['prenom'];
    $email = $_POST['email'];
    $cin = $_POST['cin'];
    $pseudo = $_POST['pseudo'];
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    
    // Validation
    if (!validateCIN($cin)) {
        $errors[] = "Le CIN doit être composé de 8 chiffres";
    }
    
    if (!validatePseudo($pseudo)) {
        $errors[] = "Le pseudo doit contenir uniquement des lettres";
    }
    
    if (!validatePassword($password)) {
        $errors[] = "Le mot de passe doit contenir au moins 8 caractères (lettres ou chiffres) et se terminer par $ ou #";
    }
    
    if ($password !== $confirm_password) {
        $errors[] = "Les mots de passe ne correspondent pas";
    }
    
    // Check if pseudo or email already exists
    $stmt = $pdo->prepare("SELECT * FROM donateur WHERE pseudo = ? OR email = ? OR CIN = ?");
    $stmt->execute([$pseudo, $email, $cin]);
    if ($stmt->fetch()) {
        $errors[] = "Pseudo, email ou CIN déjà utilisé";
    }
    
    if (empty($errors)) {
        $stmt = $pdo->prepare("INSERT INTO donateur (nom, prenom, email, CIN, pseudo, pwrd) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->execute([$nom, $prenom, $email, $cin, $pseudo, $password]);
        
        $_SESSION['user_id'] = $pdo->lastInsertId();
        $_SESSION['user_type'] = 'donateur';
        $_SESSION['pseudo'] = $pseudo;
        
        header("Location: donateur_dashboard.php");
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription Donateur - HelpHub</title>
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
                        <h3 class="text-center">Inscription Donateur</h3>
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
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="nom" class="form-label">Nom</label>
                                    <input type="text" class="form-control" id="nom" name="nom" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="prenom" class="form-label">Prénom</label>
                                    <input type="text" class="form-control" id="prenom" name="prenom" required>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label for="email" class="form-label">Email</label>
                                <input type="email" class="form-control" id="email" name="email" required>
                            </div>
                            <div class="mb-3">
                                <label for="cin" class="form-label">CIN (8 chiffres)</label>
                                <input type="text" class="form-control" id="cin" name="cin" required maxlength="8" pattern="\d{8}">
                                <small class="text-muted">Doit contenir exactement 8 chiffres</small>
                            </div>
                            <div class="mb-3">
                                <label for="pseudo" class="form-label">Pseudo</label>
                                <input type="text" class="form-control" id="pseudo" name="pseudo" required pattern="[A-Za-z]+">
                                <small class="text-muted">Lettres seulement, pas d'espaces ou de caractères spéciaux</small>
                            </div>
                            <div class="mb-3">
                                <label for="password" class="form-label">Mot de passe</label>
                                <input type="password" class="form-control" id="password" name="password" required pattern="[A-Za-z0-9]{7,}[#$]">
                                <small class="text-muted">Au moins 8 caractères (lettres/chiffres) se terminant par $ ou #</small>
                            </div>
                            <div class="mb-3">
                                <label for="confirm_password" class="form-label">Confirmer le mot de passe</label>
                                <input type="password" class="form-control" id="confirm_password" name="confirm_password" required>
                            </div>
                            <div class="d-grid">
                                <button type="submit" class="btn btn-primary">S'inscrire</button>
                            </div>
                        </form>
                        
                        <div class="mt-3 text-center">
                            <p>Déjà membre? <a href="login.php">Connectez-vous</a></p>
                            <p>Vous êtes une association? <a href="register_association.php">Inscrivez-vous ici</a></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php include __DIR__ . '/includes/footer.php'; ?>    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>