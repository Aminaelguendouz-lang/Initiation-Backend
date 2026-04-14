<?php
function carre($nombre, $b) {
    $carre = $nombre ** 2 * $b;
    // $carre = pow($nombre, 2);

    return $carre;
} 
$resultat = carre(8, 2);
echo $resultat;

echo "<br>";


?>