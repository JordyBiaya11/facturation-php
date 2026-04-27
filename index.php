<?php
require_once 'config/database.php';
include 'includes/header.php';

$database = new Database();
$db = $database->getConnection();

// Statistiques
$nb_clients = $db->query("SELECT COUNT(*) FROM clients")->fetchColumn();
$nb_produits = $db->query("SELECT COUNT(*) FROM produits")->fetchColumn();
$nb_factures = $db->query("SELECT COUNT(*) FROM factures")->fetchColumn();
$ca_total = $db->query("SELECT SUM(total) FROM factures WHERE statut = 'payée'")->fetchColumn();
?>

<h1>Système de Facturation</h1>

<div style="display: flex; justify-content: space-around; margin: 30px 0;">
    <div style="text-align: center; padding: 20px; background: #007bff; color: white; border-radius: 5px;">
        <h3>Clients</h3>
        <h2><?php echo $nb_clients; ?></h2>
    </div>
    <div style="text-align: center; padding: 20px; background: #28a745; color: white; border-radius: 5px;">
        <h3>Produits</h3>
        <h2><?php echo $nb_produits; ?></h2>
    </div>
    <div style="text-align: center; padding: 20px; background: #ffc107; color: black; border-radius: 5px;">
        <h3>Factures</h3>
        <h2><?php echo $nb_factures; ?></h2>
    </div>
    <div style="text-align: center; padding: 20px; background: #dc3545; color: white; border-radius: 5px;">
        <h3>CA Total</h3>
        <h2><?php echo number_format($ca_total ?? 0, 2); ?> €</h2>
    </div>
</div>

<?php include 'includes/footer.php'; ?>