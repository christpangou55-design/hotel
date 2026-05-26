<?php
$serveur = "localhost";
$utilisateur = "root";  // Changez si différent
$motdepasse = "";       // Votre mot de passe MySQL
$base = "hotel_reservations";

try {
    $pdo = new PDO("mysql:host=$serveur;dbname=$base;charset=utf8", 
                   $utilisateur, $motdepasse);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die("Erreur de connexion: " . $e->getMessage());
}
?>
