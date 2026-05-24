<?php
$host = "localhost";
$dbname = "new_data_base";
$username = "root";
$password = "";

try {
    $connexion = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8",
        $username,
        $password
    );
    $connexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Erreur de connexion : " . $e->getMessage());
}

// Lire les données
$sql = "SELECT id_carte, Nom_Postnom, Age, Adress FROM electeur";
$requete = $connexion->query($sql);
$electeurs = $requete->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Liste des électeurs</title>
</head>
<body>
    <h1>Liste des électeurs</h1>
    <table border="1" cellpadding="5">
        <tr>
            <th>ID Carte</th>
            <th>Nom & Postnom</th>
            <th>Âge</th>
            <th>Adresse</th>
        </tr>
        <?php foreach ($electeurs as $e): ?>
        <tr>
            <td><?= htmlspecialchars($e['id_carte']) ?></td>
            <td><?= htmlspecialchars($e['Nom_Postnom']) ?></td>
            <td><?= htmlspecialchars($e['Age']) ?></td>
            <td><?= htmlspecialchars($e['Adress']) ?></td>
        </tr>
        <?php endforeach; ?>
    </table>
</body>
</html>
