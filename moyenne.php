<?php

function calculerMoyenne($note1, $note2, $note3) {
    $moyenne = ($note1 + $note2 + $note3) / 3;
    return $moyenne;
}

function afficherResultat($nom, $moyenne) {

    $moyenne = number_format($moyenne, 2, ', ', ' ');

    if ($moyenne >= 10) {
        echo $nom . " a une moyenne de " . $moyenne . " : Suffisante ";
    } else {
        echo $nom . " a une moyenne de " . $moyenne . " : Insuffisante ";
    }
}

$moyenne = calculerMoyenne(15, 10, 13);
afficherResultat("Alice", $moyenne);

?>

