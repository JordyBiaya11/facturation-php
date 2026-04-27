<?php
require_once 'config/database.php';
include 'includes/header.php';

$database = new Database();
$db = $database->getConnection();

// Récupérer clients et produits
$clients = $db->query("SELECT id, nom FROM clients ORDER BY nom")->fetchAll(PDO::FETCH_ASSOC);
$produits = $db->query("SELECT id, nom, prix FROM produits ORDER BY nom")->fetchAll(PDO::FETCH_ASSOC);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $db->beginTransaction();
        
        // Insérer la facture
        $query = "INSERT INTO factures (client_id, date_facture, total) VALUES (:client_id, :date_facture, 0)";
        $stmt = $db->prepare($query);
        $stmt->execute([
            ':client_id' => $_POST['client_id'],
            ':date_facture' => $_POST['date_facture']
        ]);
        
        $facture_id = $db->lastInsertId();
        $total_facture = 0;
        
        // Insérer les lignes de facture
        foreach ($_POST['produits'] as $index => $produit_id) {
            if (!empty($produit_id) && $_POST['quantites'][$index] > 0) {
                // Récupérer le prix du produit
                $stmt_produit = $db->prepare("SELECT prix FROM produits WHERE id = :id");
                $stmt_produit->execute([':id' => $produit_id]);
                $prix = $stmt_produit->fetchColumn();
                
                $quantite = $_POST['quantites'][$index];
                $total_ligne = $prix * $quantite;
                $total_facture += $total_ligne;
                
                $query_ligne = "INSERT INTO lignes_facture (facture_id, produit_id, quantite, prix_unitaire, total_ligne) 
                               VALUES (:facture_id, :produit_id, :quantite, :prix_unitaire, :total_ligne)";
                $stmt_ligne = $db->prepare($query_ligne);
                $stmt_ligne->execute([
                    ':facture_id' => $facture_id,
                    ':produit_id' => $produit_id,
                    ':quantite' => $quantite,
                    ':prix_unitaire' => $prix,
                    ':total_ligne' => $total_ligne
                ]);
            }
        }
        
        // Mettre à jour le total de la facture
        $stmt_update = $db->prepare("UPDATE factures SET total = :total WHERE id = :id");
        $stmt_update->execute([':total' => $total_facture, ':id' => $facture_id]);
        
        $db->commit();
        header("Location: view_invoice.php?id=" . $facture_id);
        exit();
        
    } catch (Exception $e) {
        $db->rollBack();
        echo "<div style='color: red; padding: 10px;'>Erreur : " . $e->getMessage() . "</div>";
    }
}
?>

<h2>Créer une Nouvelle Facture</h2>

<form method="POST" action="" id="invoiceForm">
    <div class="form-group">
        <label>Client :</label>
        <select name="client_id" required>
            <option value="">Sélectionner un client</option>
            <?php foreach($clients as $client): ?>
            <option value="<?php echo $client['id']; ?>"><?php echo $client['nom']; ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    
    <div class="form-group">
        <label>Date de facture :</label>
        <input type="date" name="date_facture" value="<?php echo date('Y-m-d'); ?>" required>
    </div>
    
    <h3>Produits</h3>
    <div id="productsList">
        <div class="product-row" style="display: flex; gap: 10px; margin-bottom: 10px;">
            <select name="produits[]" required style="flex: 1;">
                <option value="">Sélectionner un produit</option>
                <?php foreach($produits as $produit): ?>
                <option value="<?php echo $produit['id']; ?>">
                    <?php echo $produit['nom'] . ' - ' . number_format($produit['prix'], 2) . ' €'; ?>
                </option>
                <?php endforeach; ?>
            </select>
            <input type="number" name="quantites[]" placeholder="Quantité" min="1" value="1" 
                   required style="width: 100px;">
            <button type="button" class="btn btn-danger" onclick="removeProduct(this)">✕</button>
        </div>
    </div>
    
    <button type="button" class="btn btn-success" onclick="addProduct()" style="margin: 10px 0;">
        + Ajouter un produit
    </button>
    <br>
    <button type="submit" class="btn btn-primary">Créer la Facture</button>
</form>

<script>
function addProduct() {
    const productList = document.getElementById('productsList');
    const newRow = document.createElement('div');
    newRow.className = 'product-row';
    newRow.style.cssText = 'display: flex; gap: 10px; margin-bottom: 10px;';
    
    newRow.innerHTML = `
        <select name="produits[]" required style="flex: 1;">
            <option value="">Sélectionner un produit</option>
            <?php foreach($produits as $produit): ?>
            <option value="<?php echo $produit['id']; ?>">
                <?php echo $produit['nom'] . ' - ' . number_format($produit['prix'], 2) . ' €'; ?>
            </option>
            <?php endforeach; ?>
        </select>
        <input type="number" name="quantites[]" placeholder="Quantité" min="1" value="1" 
               required style="width: 100px;">
        <button type="button" class="btn btn-danger" onclick="removeProduct(this)">✕</button>
    `;
    
    productList.appendChild(newRow);
}

function removeProduct(button) {
    const rows = document.querySelectorAll('.product-row');
    if (rows.length > 1) {
        button.parentElement.remove();
    } else {
        alert('Vous devez avoir au moins un produit');
    }
}
</script>

<?php include 'includes/footer.php'; ?>