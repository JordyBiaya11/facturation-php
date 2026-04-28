<?php
require_once 'config/database.php';
include 'includes/header.php';

$database = new Database();
$db = $database->getConnection();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $query = "INSERT INTO clients (nom, email, adresse, telephone) VALUES (:nom, :email, :adresse, :telephone)";
    $stmt = $db->prepare($query);
    
    $stmt->bindParam(':nom', $_POST['nom']);
    $stmt->bindParam(':email', $_POST['email']);
    $stmt->bindParam(':adresse', $_POST['adresse']);
    $stmt->bindParam(':telephone', $_POST['telephone']);
    
    if ($stmt->execute()) {
        echo '<div class="alert-success">Client ajouté avec succès !</div>';
    }
}

$clients = $db->query("SELECT * FROM clients ORDER BY created_at DESC")->fetchAll(PDO::FETCH_ASSOC);
?>

<h2>Ajouter un Client</h2>

<form method="POST">
    <div class="form-group">
        <label>Nom :</label>
        <input type="text" name="nom" required>
    </div>
    
    <div class="form-group">
        <label>Email :</label>
        <input type="email" name="email">
    </div>
    
    <div class="form-group">
        <label>Adresse :</label>
        <textarea name="adresse" rows="3"></textarea>
    </div>
    
    <div class="form-group">
        <label>Téléphone :</label>
        <input type="text" name="telephone">
    </div>
    
    <button type="submit" class="btn btn-primary">Ajouter le client</button>
</form>

<h3>Liste des Clients</h3>
<table class="data-table">
    <thead>
        <tr>
            <th>ID</th>
            <th>Nom</th>
            <th>Email</th>
            <th>Téléphone</th>
            <th>Date</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach($clients as $client): ?>
        <tr>
            <td><?php echo $client['id']; ?></td>
            <td><?php echo htmlspecialchars($client['nom']); ?></td>
            <td><?php echo htmlspecialchars($client['email']); ?></td>
            <td><?php echo htmlspecialchars($client['telephone']); ?></td>
            <td><?php echo date('d/m/Y', strtotime($client['created_at'])); ?></td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<?php include 'includes/footer.php'; ?>