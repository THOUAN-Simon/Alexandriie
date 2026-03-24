


function close_reservation_emprunt() {
    document.getElementById('container_big_emprunt').style.display = 'none';
    document.getElementById('assombrir_background').style.display = 'none';
}





// Need to set up Title, auteurs, description editeur class, reservation livre et emprunt livre, etagères.

function afficher_ecran_emprunt_reserve($isbn) {
    //Affichage de l'overlay
    //document.getElementById('container_big_emprunt').style.display = 'flex';
    //document.getElementById('assombrir_background').style.display = 'unset';

    $content = document.getElementById('description-complete-' + $isbn).textContent;
    document.getElementById('description').textContent = $content;
    $titre = document.getElementById('titre-' + $isbn).textContent;
    document.getElementById('titre-big-emprunt').textContent = $titre;
    $source_image = get_medium_cover_url($isbn);
    document.getElementById('image-reservation').src = get_medium_cover_url($isbn);
    $editeur = document.getElementById('editeur-' + $isbn).textContent;
    document.getElementById('editeur-big-display').textContent = $editeur;
    // AFfichage des auteur et des étagères.
    add_all_auteur_from_isbn($isbn);
    add_all_etagere_from_isbn($isbn);
    //Récupération de l'état du livre depuis le HTML.
    $is_disponible_status = document.getElementById('disponibilite-' + $isbn).textContent;
    $is_disponible = $is_disponible_status.includes("Disponible");
    document.getElementById('disponible-reserve-big-display').classList = document.getElementById('disponibilite-' + $isbn).classList;
    document.getElementById('disponible-reserve-big-display').querySelector("h4").textContent = $is_disponible_status;
    if (!$is_disponible) {
        document.getElementById('big-display-emprunt-button').setAttribute("disabled", !$is_disponible);
    } else {
        document.getElementById('big-display-emprunt-button').removeAttribute("disabled");
    }
    document.getElementById('big-display-emprunt-button').textContent = "Emprunter";
    document.getElementById('big-display-emprunt-button').setAttribute("onclick", 'bouton_big_display_emprunt_clicked(\'' + $isbn + '\')');
    if (!isAuthenticated) {
        document.getElementById('big-display-emprunt-button').textContent = "CONNECTION REQUISE";
        document.getElementById('big-display-emprunt-button').setAttribute("disabled", true);
    } else {
        // Si l'utilisateur est connecté, on récupère l'état "réel" des livres qui arrive après celui affiché par l'HTML.
        (async () => {
            const $statut = await get_statut_from_isbn($isbn);
            big_display_set_statut($statut, $isbn);
            console.log("Statut du livre :", $statut);
        })();
    }
    // Update the modal's content.

}




const exampleModal = document.getElementById('bigDisplay')
if (exampleModal) {
    exampleModal.addEventListener('show.bs.modal', event => {
        // Button that triggered the modal
        const button = event.relatedTarget
        // Extract info from data-bs-* attributes
        const recipient = button.getAttribute('data-bs-whatever')
        // If necessary, you could initiate an Ajax request here
        // and then do the updating in a callback.
        //Récupération des données dans l'HTML existant
        $isbn = recipient

        console.log("modal opened : " + recipient)

        afficher_ecran_emprunt_reserve($isbn);
    })
}

