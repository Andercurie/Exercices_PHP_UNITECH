  <?php
  session_start();
  if(!isset($_SESSION["utilisateur"])){
    header("Location: login.php");
}
if(isset($_POST["name"])){
    $name = $_POST["name"];
    echo "<h1>".$name."</h1>";

}
else{
    echo "the true name is ".$_SESSION["utilisateur"]."";
}
    ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mon site web</title>
</head>
<body>
<form method="post" action="index.php">

<input type="text" name="name">
<input type="submit" value="envoyer">

</form>

  
</body>
</html>
