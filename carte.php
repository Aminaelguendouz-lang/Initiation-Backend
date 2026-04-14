<?php

$cartes = [
  [
    "id" => 1,
    "nom" => "Peter Sutherland",
    "image" => "https://i.pinimg.com/1200x/22/8e/c1/228ec1cedaae645687f7704a8b8f30d8.jpg",
    "acteur" => "Gabriel Basso",
    "role" => "Agent du FBI"
  ],
  [
    "id" => 2,
    "nom" => "Rose Larkin",
    "image" => "https://i.pinimg.com/736x/aa/a5/13/aaa51326256dafb38e9655a885115ab7.jpg",
    "acteur" => "Luciane Buchanan",
    "role" => "Entrepreneuse"
  ],
  [
    "id" => 3,
    "nom" => "Diane Farr",
    "image" => "https://i.pinimg.com/736x/5a/f5/73/5af573f3b76f9515e7186f401a44e47c.jpg",
    "acteur" => "Hong Chau",
    "role" => "Chef de cabinet"
  ],
  [
    "id" => 4,
    "nom" => "Chelsea Arrington",
    "image" => "https://cdn.mos.cms.futurecdn.net/v2/t:0,l:280,cw:720,ch:720,q:80,w:720/nh9FwtjiafzJFqtAGYkBfX.jpg",
    "acteur" => "Fola Evans-Akingbola",
    "role" => "Agent des services secrets"
  ]
];

$id = $_GET['id'] ?? null;
$detail = null;

foreach ($cartes as $carte) {
  if ($carte['id'] == $id) {
    $detail = $carte;
  }
}

?>

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Détail</title>
  <link rel="stylesheet" href="style.css">
</head>

<body>

<main class="contenu-detail">

<?php if ($detail) { ?>

  <img class="image-personnage" src="<?php echo $detail['image']; ?>">

  <div class="bloc-infos">
    <h1 class="nom-personnage"><?php echo $detail['nom']; ?></h1>

    <p class="info">Acteur : <?php echo $detail['acteur']; ?></p>
    <p class="info">Rôle : <?php echo $detail['role']; ?></p>

    <p class="description-personnage">
      Personnage important de la série The Night Agent.
    </p>

    <div class="flex">
      <button class="bouton-favori">Ajouter aux favoris ♡</button>
      <a class="bouton-retour" href="index.php">Retour</a>
    </div>
  </div>

<?php } ?>

</main>

</body>
</html>