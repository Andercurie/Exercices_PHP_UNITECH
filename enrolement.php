<!--

on fait le formulaire pour l'enregistrement des etudiants
 
-->
<form action="enrolement.php" method="post">
    <label for="id_carte">ID Carte :</label>
    <input type="text" name="id_carte" required><br>

    <label for="Nom_Postnom">Nom & Postnom :</label>
    <input type="text" name="Nom_Postnom" required><br>

    <label for="Age">Âge :</label>
    <input type="number" name="Age" required><br>

    <label for="Adress">Adresse :</label>
    <input type="text" name="Adress" required><br>

    <button type="submit">Enregistrer</button>

    <a href="liste_electeur.php">Voir la liste des électeurs</a>


</form>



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

// Récupérer les données du formulaire
$id_carte    = $_POST['id_carte'] ?? null;
$Nom_Postnom = $_POST['Nom_Postnom'] ?? null;
$Age         = $_POST['Age'] ?? null;
$Adress      = $_POST['Adress'] ?? null;

if ($id_carte && $Nom_Postnom && $Age && $Adress) {
    $sql = "INSERT INTO electeur (id_carte, Nom_Postnom, Age, Adress)
            VALUES (:id_carte, :Nom_Postnom, :Age, :Adress)";
    $requete = $connexion->prepare($sql);
    $requete->execute([
        ':id_carte'    => $id_carte,
        ':Nom_Postnom' => $Nom_Postnom,
        ':Age'         => $Age,
        ':Adress'      => $Adress,
    ]);
    echo " Enregistrement réussi !";
} else {
    echo " Veuillez remplir tous les champs";
}
?>
