<?php

$prix_d_achat = 1000;
$prix_de_vente = 1300;
$benefice = -$prix_d_achat + $prix_de_vente;
$TVA = $prix_d_achat*16/100;

echo "La TVA vaut ".$TVA."$</br>";
//print "hey";

if($prix_d_achat <=0){
        echo "Nombre incorrect";
}
elseif ($benefice > 0 && $TVA < $benefice){
    echo "Nous avons gagné";
}
else {
    echo "Nous avons perdu";
}