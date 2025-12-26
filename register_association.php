<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/functions.php';

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = $_POST['nom'];
    $prenom = $_POST['prenom'];
    $email = $_POST['email'];
    $cin = $_POST['cin'];
    $nom_association = $_POST['nom_association'];
    $adresse_association = $_POST['adresse_association'];
    $matricule_fiscal = $_POST['matricule_fiscal'];
    $pseudo = $_POST['pseudo'];
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    
    // Validation
    if (!validateCIN($cin)) {
        $errors[] = "Le CIN doit être composé de 8 chiffres";
    }
    
    if (!validateMatriculeFiscal($matricule_fiscal)) {
        $errors[] = "Le matricule fiscal doit être de la forme $XXX99 (3 lettres majuscules suivies de 2 chiffres)";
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
    
    $logo = null;
    if (isset($_FILES['logo']) && $_FILES['logo']['error'] === UPLOAD_ERR_OK) {
        $logo = file_get_contents($_FILES['logo']['tmp_name']);
    }
    
    $stmt = $pdo->prepare("SELECT * FROM responsable_association WHERE pseudo = ? OR email = ? OR CIN = ? OR matricule_fiscal = ?");
    $stmt->execute([$pseudo, $email, $cin, $matricule_fiscal]);
    if ($stmt->fetch()) {
        $errors[] = "Pseudo, email, CIN ou matricule fiscal déjà utilisé";
    }
    
    if (empty($errors)) {
        $stmt = $pdo->prepare("INSERT INTO responsable_association (nom, prenom, email, CIN, nom_association, adresse_association, matricule_fiscal, logo, pseudo, pwrd) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([$nom, $prenom, $email, $cin, $nom_association, $adresse_association, $matricule_fiscal, $logo, $pseudo, $password]);
        
        $_SESSION['user_id'] = $pdo->lastInsertId();
        $_SESSION['user_type'] = 'association';
        $_SESSION['pseudo'] = $pseudo;
        
        header("Location: association_dashboard.php");
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription Association - HelpHub</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
</head>
<body>
<?php include __DIR__ . '/includes/header.php'; ?>    
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-10">
                <div class="card">
                    <div class="card-header">
                        <h3 class="text-center">Inscription Responsable Association</h3>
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
                        
                        <form method="POST" enctype="multipart/form-data">
                            <h5 class="mb-3">Informations personnelles</h5>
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
                            
                            <h5 class="mb-3 mt-4">Informations de l'association</h5>
                            <div class="mb-3">
                                <label for="nom_association" class="form-label">Nom de l'association</label>
                                <input type="text" class="form-control" id="nom_association" name="nom_association" required>
                            </div>
                            <div class="mb-3">
                                <label for="adresse_association" class="form-label">Adresse de l'association</label>
                                <textarea class="form-control" id="adresse_association" name="adresse_association" required></textarea>
                            </div>
                            <div class="mb-3">
                                <label for="matricule_fiscal" class="form-label">Matricule Fiscal</label>
                                <input type="text" class="form-control" id="matricule_fiscal" name="matricule_fiscal" required pattern="^\$[A-Z]{3}\d{2}$">
                                <small class="text-muted">Format: $XXX99 (3 lettres majuscules suivies de 2 chiffres)</small>
                            </div>
                            <div class="mb-3">
                                <label for="logo" class="form-label">Logo de l'association</label>
                                <input type="file" class="form-control" id="logo" name="logo" accept="image/*">
                            </div>
                            
                            <h5 class="mb-3 mt-4">Informations de connexion</h5>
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
                            <p>Vous êtes un donateur? <a href="register_donateur.php">Inscrivez-vous ici</a></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php include __DIR__ . '/includes/footer.php'; ?>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>