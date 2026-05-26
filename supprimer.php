<?php

include 'config.php';


if (isset($_GET['id']) && ctype_digit($_GET['id'])) {
    
    $id = (int) $_GET['id']; 

    
    $sql = "DELETE FROM reservations WHERE id = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$id]);   

    
    header("Location: lister.php");
    exit;
} else {
    
    header("Location: lister.php");
    exit;
}
