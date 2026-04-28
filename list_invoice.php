<?php
require_once 'config/database.php';
include 'includes/header.php';

$database = new Database();
$db = $database->getConnection();

$query = "SELECT f.*, c.nom as client_nom 
          FROM factures f 
          JOIN clients c ON f.client_id = c.id 
          ORDER BY f.date_facture DESC";
$factures = $db->query($query)->fetchAll(PDO::FETCH_ASSOC);
?>

<h2>Liste des Factures</h2>

<table class="data-table">
    <thead>
        <tr>
            <th>N° Facture</th>
            <th>Client</th>
            <th>Date</th>
            <th>Total</th>
            <th>Statut</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach($factures as $facture): ?>
        <tr>
            <td>#<?php echo str_pad($facture['id'], 6, '0', STR_PAD_LEFT); ?></td>
            <td><?php echo htmlspecialchars($facture['client_nom']); ?></td>
            <td><?php echo date('d/m/Y', strtotime($facture['date_facture'])); ?></td>
            <td><?php echo number_format($facture['total'], 2); ?> €</td>
            <td>
                <span class="status-badge status-<?php echo $facture['statut']; ?>">
                    <?php echo $facture['statut']; ?>
                </span>
            </td>
            <td>
                <a href="view_invoice.php?id=<?php echo $facture['id']; ?>" class="btn btn-primary">Voir</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<?php include 'includes/footer.php'; ?>