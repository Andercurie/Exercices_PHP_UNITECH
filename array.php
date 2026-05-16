<?php

//                      0           1           2        3
$fruits_array = array("orange", "pineapple", "lemon", "apple");

// indexed arrays
for($x=0; $x<=count($fruits_array)-1; $x+=1){ 
    echo "les element dans le tableau sont $fruits_array[$x] </br>";
}

//associative arrays

$country_array = [
    "DRC"=> 2000000, "Rwanda" => 130000, "Kenya" => 160000
];

    echo $country_array["DRC"];


    // to learn: multidimensionl arrays, to read values in an associative array