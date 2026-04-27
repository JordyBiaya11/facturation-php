<?php
require_once 'config/database.php';
include 'includes/header.php';

$database = new Database();
$db = $database->getConnection();

$id = $_GET['id'] ?? 0;

// Récupérer les informations de la facture
$query = "SELECT f.*, c.nom as client_nom, c.email as client_email, c.adresse as client_adresse, c.telephone as client_telephone 
          FROM factures f 
          JOIN clients c ON f.client_id = c.id 
          WHERE f.id = :id";
$stmt = $db->prepare($query);
$stmt->execute([':id' => $id]);
$facture = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$facture) {
    echo "<p>Facture non trouvée</p>";
    include 'includes/footer.php';
    exit;
}

// Récupérer les lignes de la facture
$query_lignes = "SELECT lf.*, p.nom as produit_nom 
                 FROM lignes_facture lf 
                 JOIN produits p ON lf.produit_id = p.id 
                 WHERE lf.facture_id = :facture_id";
$stmt_lignes = $db->prepare($query_lignes);
$stmt_lignes->execute([':facture_id' => $id]);
$lignes = $stmt_lignes->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="invoice-header">
    <div>
        <h2>FACTURE N° <?php echo str_pad($facture['id'], 6, '0', STR_PAD_LEFT); ?></h2>
        <p>Date : <?php echo date('d/m/Y', strtotime($facture['date_facture'])); ?></p>
        <p>Statut : <?php echo strtoupper($facture['statut']); ?></p>
    </div>
    <div>
        <button onclick="window.print()" class="btn btn-primary">Imprimer</button>
        <a href="list_invoices.php" class="btn btn-warning">Retour</a>
    </div>
</div>

<div class="invoice-details">
    <h3>Client</h3>
    <p><strong><?php echo $facture['client_nom']; ?></strong></p>
    <p>Email : <?php echo $facture['client_email']; ?></p>
    <p>Adresse : <?php echo $facture['client_adresse']; ?></p>
    <p>Tél : <?php echo $facture['client_telephone']; ?></p>
</div>

<table>
    <thead>
        <tr>
            <th>Produit</th>
            <th>Prix unitaire</th>
            <th>Quantité</th>
            <th>Total</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach($lignes as $ligne): ?>
        <tr>
            <td><?php echo $ligne['produit_nom']; ?></td>
            <td><?php echo number_format($ligne['prix_unitaire'], 2); ?> €</td>
            <td><?php echo $ligne['quantite']; ?></td>
            <td><?php echo number_format($ligne['total_ligne'], 2); ?> €</td>
        </tr>
        <?php endforeach; ?>
    </tbody>
    <tfoot>
        <tr>
            <td colspan="3" style="text-align: right;"><strong>Total :</strong></td>
            <td><strong><?php echo number_format($facture['total'], 2); ?> €</strong></td>
        </tr>
    </tfoot>
</table>

<?php include 'includes/footer.php'; ?>