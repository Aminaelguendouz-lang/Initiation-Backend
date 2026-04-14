<?php
$nom = "Amina";
$bool = true;
$age = 20;

echo "Bonjour $nom";
echo "<br>";

if ($age < 18) {
    echo "Vous êtes mineur";
} else {
    echo "Vous êtes majeur";
}

echo "<br>";

$note = 12;

if ($note >= 10 && $note < 15) {
    echo "Passable";
} elseif ($note >= 15) {
    echo "Bien";
} else {
    echo "Échec";
}

echo "<br>";

// tableau associatif
$personne = [
    "nom" => "Alexis",
    "age" => 25,
    "ville" => "Paris"
];

echo $personne["nom"];
echo "<br>";

//tableau multidimentionnel

$etuidants = [
    [
    
];
];
?>

