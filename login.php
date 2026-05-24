<?php

session_start();

if($_SERVER["REQUEST_METHOD"] == "POST"){
    if($_POST["name"]== "Gloire" && $_POST["password"]=="1234"){
       $_SESSION["utilisateur"] =  $_POST["name"];
       header("Location: index.php");
    }
    else{
        echo "Tapez les bonnes coordonnées";
    }
}

?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    
<form method="post">

<input type="text" name="name">
<input type="password" name="password">
<input type="submit" value="envoyer">

</form>

</body>
</html>