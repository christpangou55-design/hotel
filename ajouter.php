<?php
include 'config.php';

if ($_POST) {
    $stmt = $pdo->prepare("INSERT INTO reservations (nom, prenom, email, telephone, date_arrivee, date_depart, nombre_personnes, type_chambre) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->execute([
        $_POST['nom'],
        $_POST['prenom'],
        $_POST['email'],
        $_POST['telephone'],
        $_POST['date_arrivee'],
        $_POST['date_depart'],
        $_POST['nombre_personnes'],
        $_POST['type_chambre']
    ]);
    $message = "✅ Réservation enregistrée avec succès!";
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Nouvelle Réservation</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>➕ Nouvelle Réservation</h1>
        
        <?php if (isset($message)) echo "<div class='alert success'>$message</div>"; ?>
        
        <form method="POST" class="form-resa">
            <div class="form-row">
                <div class="form-group">
                    <label>Nom *</label>
                    <input type="text" name="nom" required>
                </div>
                <div class="form-group">
                    <label>Prénom *</label>
                    <input type="text" name="prenom" required>
                </div>
            </div>
            
            <div class="form-row">
                <div class="form-group">
                    <label>Email *</label>
                    <input type="email" name="email" required>
                </div>
                <div class="form-group">
                    <label>Téléphone</label>
                    <input type="tel" name="telephone">
                </div>
            </div>
            
            <div class="form-row">
                <div class="form-group">
                    <label>Date Arrivée *</label>
                    <input type="date" name="date_arrivee" required>
                </div>
                <div class="form-group">
                    <label>Date Départ *</label>
                    <input type="date" name="date_depart" required>
                </div>
            </div>
            
            <div class="form-row">
                <div class="form-group">
                    <label>Nombre de personnes *</label>
                    <input type="number" name="nombre_personnes" min="1" max="5" required>
                </div>
                <div class="form-group">
                    <label>Type de chambre *</label>
                    <select name="type_chambre" required>
                        <option value="">Choisir...</option>
                        <option value="Simple">Simple (€80/nuit)</option>
                        <option value="Double">Double (€120/nuit)</option>
                        <option value="Suite">Suite (€200/nuit)</option>
                    </select>
                </div>
            </div>
            
            <button type="submit" class="btn btn-primary large">✅ Confirmer la Réservation</button>
            <a href="index.php" class="btn btn-secondary">← Retour</a>
        </form>
    </div>
</body>
</html>
