<?php
require_once 'config/database.php';
include 'includes/header.php';

$database = new Database();
$db = $database->getConnection();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $query = "INSERT INTO produits (nom, description, prix) VALUES (:nom, :description, :prix)";
    $stmt = $db->prepare($query);
    
    $stmt->bindParam(':nom', $_POST['nom']);
    $stmt->bindParam(':description', $_POST['description']);
    $stmt->bindParam(':prix', $_POST['prix']);
    
    if ($stmt->execute()) {
        echo '<div class="alert-success">Produit ajouté avec succès !</div>';
    }
}

$produits = $db->query("SELECT * FROM produits ORDER BY created_at DESC")->fetchAll(PDO::FETCH_ASSOC);
?>

<h2>Ajouter un Produit</h2>

<form method="POST">
    <div class="form-group">
        <label>Nom du produit :</label>
        <input type="text" name="nom" required>
    </div>
    
    <div class="form-group">
        <label>Description :</label>
        <textarea name="description" rows="3"></textarea>
    </div>
    
    <div class="form-group">
        <label>Prix (FC) :</label>
        <input type="number" step="0.01" name="prix" required>
    </div>
    
    <button type="submit" class="btn btn-primary">Ajouter le produit</button>
</form>

<h3>Liste des Produits</h3>
<table class="data-table">
    <thead>
        <tr>
            <th>ID</th>
            <th>Nom</th>
            <th>Description</th>
            <th>Prix</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach($produits as $produit): ?>
        <tr>
            <td><?php echo $produit['id']; ?></td>
            <td><?php echo htmlspecialchars($produit['nom']); ?></td>
            <td><?php echo htmlspecialchars($produit['description']); ?></td>
            <td><?php echo number_format($produit['prix'], 2); ?> FC</td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<?php include 'includes/footer.php'; ?>