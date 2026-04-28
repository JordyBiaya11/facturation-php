<?php
require_once 'config/database.php';
include 'includes/header.php';

$database = new Database();
$db = $database->getConnection();

$nb_clients = $db->query("SELECT COUNT(*) FROM clients")->fetchColumn();
$nb_produits = $db->query("SELECT COUNT(*) FROM produits")->fetchColumn();
$nb_factures = $db->query("SELECT COUNT(*) FROM factures")->fetchColumn();
$ca_total = $db->query("SELECT SUM(total) FROM factures WHERE statut = 'payée'")->fetchColumn();
?>

<div class="dashboard">
    <h1 class="dashboard-title">Tableau de bord</h1>
    
    <div class="stats-grid">
        <div class="stat-card">
            <h3>Clients</h3>
            <p class="stat-number"><?php echo $nb_clients; ?></p>
        </div>
        
        <div class="stat-card">
            <h3>Produits</h3>
            <p class="stat-number"><?php echo $nb_produits; ?></p>
        </div>
        
        <div class="stat-card">
            <h3>Factures</h3>
            <p class="stat-number"><?php echo $nb_factures; ?></p>
        </div>
        
        <div class="stat-card">
            <h3>Chiffre d'affaires</h3>
            <p class="stat-number"><?php echo number_format($ca_total ?? 0, 2); ?> Fc</p>
        </div>
    </div>
    
    <div class="recent-activity">
        <h2>Dernières factures</h2>
        
        <?php
        $query = "SELECT f.*, c.nom as client_nom 
                  FROM factures f 
                  JOIN clients c ON f.client_id = c.id 
                  ORDER BY f.created_at DESC 
                  LIMIT 5";
        $recent_factures = $db->query($query)->fetchAll(PDO::FETCH_ASSOC);
        
        if (count($recent_factures) > 0):
        ?>
        <table class="data-table">
            <thead>
                <tr>
                    <th>N° Facture</th>
                    <th>Client</th>
                    <th>Date</th>
                    <th>Montant</th>
                    <th>Statut</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($recent_factures as $facture): ?>
                <tr>
                    <td>
                        <a href="view_invoice.php?id=<?php echo $facture['id']; ?>">
                            #<?php echo str_pad($facture['id'], 5, '0', STR_PAD_LEFT); ?>
                        </a>
                    </td>
                    <td><?php echo htmlspecialchars($facture['client_nom']); ?></td>
                    <td><?php echo date('d/m/Y', strtotime($facture['date_facture'])); ?></td>
                    <td><?php echo number_format($facture['total'], 2); ?> €</td>
                    <td>
                        <span class="status-badge status-<?php echo $facture['statut']; ?>">
                            <?php echo $facture['statut']; ?>
                        </span>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <?php else: ?>
        <p class="empty-message">Aucune facture pour le moment.</p>
        <?php endif; ?>
    </div>
</div>

<?php include 'includes/footer.php'; ?>