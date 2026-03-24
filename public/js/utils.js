
function get_base_url(){
    return "https://alexandriie.iiens.net";
}

function get_small_cover_url($isbn){
    return get_base_url() + "/couvertures/small/" + $isbn +".jpg";
}

function get_medium_cover_url($isbn){
    return get_base_url() + "/couvertures/medium/" + $isbn +".jpg";
}

function get_large_cover_url($isbn){
    return get_base_url() + "/couvertures/large/" + $isbn +".jpg";
}

function add_all_auteur_from_isbn($isbn){
        $auteur_nombre = document.getElementById('big-display-nombre-auteur-' + $isbn).textContent;
        $container_auteur = document.getElementById("auteur-container-big-display") 
        while ($container_auteur.firstChild) {
            $container_auteur.removeChild($container_auteur.lastChild);
        }
        for($i=0;$i<$auteur_nombre;$i+=1){
            $auteur_name = document.getElementById('big-display-auteur-' + $isbn + "-" + $i).textContent;
            const div_auteur = document.createElement("div");
            div_auteur.innerText = $auteur_name;
            div_auteur.className = "auteur-big-display";
            document.getElementById("auteur-container-big-display").appendChild(div_auteur);
        }
}

function add_all_etagere_from_isbn($isbn){
        $auteur_nombre = document.getElementById('big-display-nombre-etagere-' + $isbn).textContent;
        $container_auteur = document.getElementById("etagere-container-big-display") 
        while ($container_auteur.firstChild) {
            $container_auteur.removeChild($container_auteur.lastChild);
        }
        for($i=0;$i<$auteur_nombre;$i+=1){
            $etagere_id = document.getElementById('big-display-etagere-' + $isbn + "-" + $i).textContent;
            const div_auteur = document.createElement("div");
            div_auteur.innerText = "Et." + $etagere_id + ", ";
            div_auteur.className = "etagere-big-display";
            document.getElementById("etagere-container-big-display").appendChild(div_auteur);
        }
}

//Envoie une requete POST a emprunt.php qui lui répond par success si le livre est emprunté et sinon renvoie un echec.
function bouton_big_display_emprunt_clicked($isbn){
    console.log("Try to emprunt livre :" + $isbn)

    document.getElementById('big-display-emprunt-button').setAttribute("disabled","true");
    

    // Créer un objet FormData comme un vrai formulaire HTML
    const formData = new FormData();
    formData.append("isbn", $isbn);

    // Envoyer la requête POST
    fetch("https://alexandriie.iiens.net/php/emprunt.php", {
        method: "POST",
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        console.log(data);
        if (data.success) {
            console.log("✅ " + data.message);
            //Update teh statut of the book
            (async () => {
                const $statut = await get_statut_from_isbn($isbn);
                big_display_set_statut($statut, $isbn);
                console.log("Statut du livre :", $statut);
            })();
            document.getElementById('big-display-emprunt-button').textContent = "Emprunté !";
            big_display_set_statut("DEJA_EMPRUNTE",$isbn);
        } else {
            console.log("❌ " + data.message);
            document.getElementById('big-display-emprunt-button').textContent = "Une erreur s'est produite :(";
        }
    }).catch(error => console.error("Erreur :", error));
}

//Envoie une requete POST a rendre_emprunt.php qui lui répond par success si le livre est rendu et sinon renvoie un echec.
function bouton_big_display_rendre_emprunt_clicked($isbn){
    console.log("Try to rendre livre :" + $isbn)

    document.getElementById('big-display-emprunt-button').setAttribute("disabled","true");
    

    // Créer un objet FormData comme un vrai formulaire HTML
    const formData = new FormData();
    formData.append("isbn", $isbn);

    // Envoyer la requête POST
    fetch("https://alexandriie.iiens.net/php/rendre_emprunt.php", {
        method: "POST",
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        console.log(data);
        if (data.success) {
            console.log("✅ " + data.message);
            //Update teh statut of the book
            (async () => {
                const $statut = await get_statut_from_isbn($isbn);
                big_display_set_statut($statut,$isbn);
                console.log("Statut du livre :", $statut);
            })();
        } else {
            console.log("❌ " + data.message);
            document.getElementById('big-display-emprunt-button').textContent = "Une erreur s'est produite :(";
        }
    }).catch(error => console.error("Erreur :", error));
}


/**
 * The display class of the buttons depending on the statut inputed
 * DISPONIBLE -> Réserver ou Emprunter
 * INDISPONIBLE -> Réserver
 * DEJA-EMPRUNTE -> Rien
 * DEJA-RESERVE -> Emprunter
 */
function big_display_set_statut(new_statut, $isbn){
    $display_statut_class = "";
    $new_text_emprunt_button = "";
    $is_emprunt_possible = true;
    $is_reservation_possible = true;
    $display_statut_text = "";
    $is_rendre_possible = false;
    if(new_statut == "DISPONIBLE"){
        $display_statut_class = "disponible-reserve-div-article emprunte-self-div-article text-bg-success";
        $new_text_emprunt_button = "Emprunter";
        $display_statut_text = "Disponible";
    }else if(new_statut == "INDISPONIBLE"){
        $display_statut_class = "disponible-reserve-div-article emprunte-self-div-article indisponible-div-article text-bg-danger";
        $new_text_emprunt_button = "Livre Indisponible !";
        $is_emprunt_possible = false;
        $display_statut_text = "Indisponible";
    }else if(new_statut == "DEJA_EMPRUNTE"){
        $display_statut_class = "disponible-reserve-div-article emprunte-self-div-article text-bg-info";
        $new_text_emprunt_button = "Rendre";
        $is_emprunt_possible = false;
        $is_reservation_possible = false;
        $is_rendre_possible = true;
        $display_statut_text = "Déjà Emprunté";
    }else if(new_statut == "DEJA_RESERVE"){
        $display_statut_class = "disponible-reserve-div-article emprunte-self-div-article reserve-self-div-article";
        $new_text_emprunt_button = "Vous avez déjà réservé ce livre !";
        $display_statut_text = "Déjà Réservé";
        $is_reservation_possible = false;
    }else{
        $display_statut_class = "disponible-reserve-div-article emprunte-self-div-article indisponible-div-article text-bg-danger";
        $new_text_emprunt_button = "Erreur :(";
        $display_statut_text = "Erreur";
        $is_reservation_possible = false;
        $is_emprunt_possible = false;
    }
    if(! $is_emprunt_possible && ! $is_rendre_possible){
        document.getElementById('big-display-emprunt-button').setAttribute("disabled","true");
    }else{
        document.getElementById('big-display-emprunt-button').removeAttribute("disabled");
    }
    if($is_rendre_possible){
        document.getElementById('big-display-emprunt-button').setAttribute("onclick","bouton_big_display_rendre_emprunt_clicked(\'" + $isbn + "\')");
    }else{
        document.getElementById('big-display-emprunt-button').setAttribute("onclick","bouton_big_display_emprunt_clicked(\'" + $isbn + "\')");
    }
    
    document.getElementById('big-display-emprunt-button').textContent = $new_text_emprunt_button;
    document.getElementById('small-disponible-ou-pas-big-display').textContent = $display_statut_text;
    document.getElementById('disponible-reserve-big-display').className = $display_statut_class;
}

// Envoie une requête GET à statut_livre.php
async function get_statut_from_isbn(isbn) {
    const params = new URLSearchParams({ isbn });

    try {
        const response = await fetch("https://alexandriie.iiens.net/php/statut_livre.php?" + params.toString());
        const data = await response.json();

        if (data.success) {
            return data.statut_livre;
        } else {
            return null;
        }
    } catch (error) {
        console.error("Erreur :", error);
        return null;
    }
}


//Seems unused ??
function bouton_big_display_reserver_clicked($isbn){
    console.log("Try to reserver livre :" + $isbn)
}

//Seems unused ??
async function marquer_comme_rendu(isbn){
    const params = new URLSearchParams({ isbn });
    try {
        document.getElementById("button-reservation-rendre-"+isbn).setAttribute("disabled","true");
        const response = await fetch("https://alexandriie.iiens.net/php/marquer_comme_rendu.php?" + params.toString());
        const data = await response.json();
        
        if (data.success) {
            document.getElementById("button-reservation-rendre-"+isbn).textContent = "Rangé !";
            return data.message;
        } else {
            document.getElementById("button-reservation-rendre-"+isbn).textContent = "Erreur :(" + data.message;
            return null;
        }
    } catch (error) {
        console.error("Erreur :", error);
        return null;
    }
}