let grilleHtml = document.getElementById("grille");
let messageErreur = document.getElementById("erreur");

async function chargerCasting() {

  try {

    let reponse = await fetch("https://api.tvmaze.com/singlesearch/shows?q=the%20night%20agent&embed=cast");
    let donnees = await reponse.json();
    let casting = donnees._embedded.cast;

    casting.forEach((membre) => {

      let acteur = membre.person;
      let personnage = membre.character;
      let image = acteur.image.medium;

      let carte = document.createElement("article");
      carte.className = "card";

      carte.innerHTML = `
        <img class="cardImg" src="${image}" alt="${acteur.name}">
        <div class="cardBody">
          <div>
            <h2 class="cardTitle">${personnage.name}</h2>
            <p class="info">${acteur.name}</p>
          </div>
        </div>
      `;

      grilleHtml.appendChild(carte);
    });

  } catch (e) {
    messageErreur.textContent = "Impossible de charger le casting.";
    messageErreur.style.display = "block";
  }

}

chargerCasting();
