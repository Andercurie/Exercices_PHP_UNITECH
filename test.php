<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Enregistrement électeur</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }
        .form-container {
            background: #fff;
            padding: 20px 30px;
            border-radius: 8px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
            width: 350px;
        }
        h1 {
            text-align: center;
            color: #333;
        }
        label {
            display: block;
            margin-top: 10px;
            font-weight: bold;
            color: #555;
        }
        input {
            width: 100%;
            padding: 8px;
            margin-top: 5px;
            border: 1px solid #ccc;
            border-radius: 4px;
        }
        button {
            margin-top: 15px;
            width: 100%;
            padding: 10px;
            background: #007BFF;
            color: white;
            border: none;
            border-radius: 4px;
            font-size: 16px;
            cursor: pointer;
        }
        button:hover {
            background: #0056b3;
        }
        a {
            display: block;
            text-align: center;
            margin-top: 15px;
            color: #007BFF;
            text-decoration: none;
        }
        a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="form-container">
        <h1>Enregistrement</h1>
        <form action="enrolement.php" method="post">
            <label for="id_carte">ID Carte :</label>
            <input type="text" name="id_carte" required>

            <label for="Nom_Postnom">Nom & Postnom :</label>
            <input type="text" name="Nom_Postnom" required>

            <label for="Age">Âge :</label>
            <input type="number" name="Age" required>

            <label for="Adress">Adresse :</label>
            <input type="text" name="Adress" required>

            <button type="submit">Enregistrer</button>
        </form>
        <a href="liste.php">Voir la liste des électeurs</a>
    </div>
</body>
</html>
