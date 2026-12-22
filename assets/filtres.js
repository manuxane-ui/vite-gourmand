const formulaireFiltres = document.querySelector(".filtres-menus");
const erreurPrix = document.querySelector("#erreurPrix");

console.log (formulaireFiltres);

formulaireFiltres.addEventListener("submit", async function(event) {
    event.preventDefault();

    const donneesFiltres = new FormData(formulaireFiltres);

    // Récupération des deux prix
    const prixMin = Number(donneesFiltres.get("prixMin"));
    const prixMax = donneesFiltres.get("prixMax");

    // Vérification de la cohérence des prix
    if (prixMax !== "" && prixMin > Number(prixMax)) {
        erreurPrix.textContent = "Le prix minimum dépasse le prix maximum";
        erreurPrix.classList.remove("d-none");
        return;
    }

    erreurPrix.classList.add("d-none");

    // Construction des paramètres de l'URL
    const parametres = new URLSearchParams(donneesFiltres);
    console.log(parametres.toString());

    // Envoie de la requête
    const reponse = await fetch("/nos-menus?" + parametres.toString());
    console.log(reponse);

    // Vérification du statut HTTP
    if (!reponse.ok) {
        const donneesErreur = await reponse.json();

        erreurPrix.textContent = donneesErreur.erreur;
        erreurPrix.classList.remove("d-none");
    
    return;
    }

    console.log(Object.fromEntries(donneesFiltres));
});

// Réinitialisation du message d'erreur
formulaireFiltres.addEventListener("reset", function() {
    erreurPrix.classList.add("d-none");
    erreurPrix.textContent = "";
});