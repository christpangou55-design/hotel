<?php include 'config.php'; 

$stmt = $pdo->query("SELECT * FROM reservations ORDER BY date_creation DESC");
$reservations = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Liste des Réservations</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>📋 Toutes les Réservations</h1>
        <a href="index.php" class="btn btn-secondary">← Accueil</a>
        
        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Client</th>
                        <th>Email</th>
                        <th>Tél</th>
                        <th>Arrivée</th>
                        <th>Départ</th>
                        <th>Personnes</th>
                        <th>Chambre</th>
                        <th>Statut</th>
                        <th>Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($reservations as $resa): ?>
                    <tr class="<?php echo $resa['statut'] == 'annulée' ? 'annulee' : ''; ?>">
                        <td><?php echo $resa['id']; ?></td>
                        <td><?php echo htmlspecialchars($resa['prenom'].' '.$resa['nom']); ?></td>
                        <td><?php echo htmlspecialchars($resa['email']); ?></td>
                        <td><?php echo htmlspecialchars($resa['telephone'] ?: '-'); ?></td>
                        <td><?php echo date('d/m', strtotime($resa['date_arrivee'])); ?></td>
                        <td><?php echo date('d/m', strtotime($resa['date_depart'])); ?></td>
                        <td><?php echo $resa['nombre_personnes']; ?></td>
                        <td><?php echo $resa['type_chambre']; ?></td>
                        <td>
                            <span class="statut <?php echo $resa['statut']; ?>">
                                <?php echo ucfirst($resa['statut']); ?>
                            </span>
                        </td>
                        <td><?php echo date('d/m H:i', strtotime($resa['date_creation'])); ?></td>

                        <td>
                               <a 
                                  href="supprimer.php?id=<?php echo $resa['id']; ?>" 
                                  class="btn btn-secondary"
                                  onclick="return confirm('Supprimer cette réservation ?');">
                                  Supprimer
                                </a>
                        </td>


                    </tr>
                    <?php endforeach; ?>
                </tbody>

                


            </table>
        </div>
        
        <?php if (empty($reservations)): ?>
        <div class="alert info">Aucune réservation pour le moment.</div>
        <?php endif; ?>
    </div>
</body>
</html>
