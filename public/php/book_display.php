<!-- Le but de ce fichier est d'être inclut une fois au début d'un script, puis, d'être appelé a l'aide de la fonction display_book_horizontal_from_ibsn.-->

<!-- To include style sheet !-->
 

<link rel="stylesheet" href="../css/book_display.css">



<?php 
	//Include all required file.
	//fichiers de config
	// Pour l'instant on ouvre une connexion pour chaque demande, mais a terme, il faudra une seule connexion pour toute les demande pour aller plus vite.
    require_once __DIR__ . "/utils.php";
    require_once __DIR__ . "/utils_js.php";
    require_once __DIR__ . "/sql_wraper.php";
?>

<?php
//Display a book record in the horizontal format given an isbn in entry.
function display_book_horizontal_from_ibsn($isbn, $is_en_rangement = false) {
    $titre = "";
    $description = "";
    $titre = get_titre_livre($isbn);
    $is_livre_trouve = true;
    if($titre != null){
        $description_complete = get_description_livre($isbn);
        $description = mb_strimwidth($description_complete, 0, 430, "...");
        $image_source_medium = get_medium_cover_url($isbn);
        $image_source_large = get_large_cover_url($isbn);
        $image_alt = "Couverture du livre ".$titre;
        //Concatenate all authors name
        $auteur = "";
        $all_auteurs = get_auteurs_from_isbn($isbn);
        if(isset($all_auteurs)){
            for($i=0;$i<sizeof($all_auteurs);$i+=1){
                $auteur_olid = $all_auteurs[$i];
                $auteur_name = get_auteur_from_OLID($auteur_olid);
                if(isset($auteur_name)){
                    if($i>0){
                        $auteur = $auteur . ", ";
                    }
                    $auteur = $auteur . $auteur_name;
                }
            }
        }
        $auteur = mb_strimwidth($auteur,0,70,"...");
        //Get editeur name
        $editeur = get_editeur_livre($isbn);
        //Get disponibility
        $is_disponible = is_disponible_from_isbn($isbn);
        //Get etagère
        $all_id_etagere = get_all_id_etagere($isbn);
        $chaine_etagere_concaténée = "";
        for($i=0;$i<sizeof($all_id_etagere);$i+=1){
            $chaine_etagere_concaténée = $chaine_etagere_concaténée . $all_id_etagere[$i] . ", ";
        }
        if($chaine_etagere_concaténée == ""){
            $chaine_etagere_concaténée = "N/A";
        }
        
        $etagere_id = $chaine_etagere_concaténée;
        $etagere_auteur_editeur = "Et ".$etagere_id . $auteur .", ". $editeur;
        $etagere_auteur_editeur = mb_strimwidth($etagere_auteur_editeur,0,80,"...");

    }else{
        $is_livre_trouve = false;
        $titre = "ISBN " . $isbn . " NON TROUVE DANS LA DB.";
        $image_source_medium = get_medium_cover_url($isbn);
        $image_source_large = get_large_cover_url($isbn);
        $image_alt = "Couverture du livre qui a comme isbn : ".$isbn." non trouvée";
        $etagere_auteur_editeur = "";
        $etagere_id = "N/A, ";
        $description = "Lorem ipsum dolor sit amet consectetur adipisicing elit. Laborum optio tempore reiciendis laudantium obcaecati, bLorem ipsum dolor sit amet consectetur adipisicing elit. Laborum optio tempore reiciendis laudantium obcaecati, bLorem ipsum dolor sit amet consectetur adipisicing elit. Laborum optio tempore reiciendis laudantium obcaecati, blanditiis quasi quisquam officia adipisci possimus? Itaque soluta nobis fugit corporis, iure repellendus quas veritatis eveniet.";
        $description = mb_strimwidth($description,0,430,"...");
        $description = "Faites attention a emprunter uniquement des livres d'Alexandriie et de ne pas prendre ceux du Baka. <br> Demander a un ADMIN d'Alexandriie d'ajouter votre livre !";
        $description_complete = $description;
        $is_disponible = false;
    }

    $disponibilite = "";
    $id_disponible = "";
    $statut_livre = get_statut_livre_from_isbn($isbn);
    if($statut_livre == "DISPONIBLE"){
        $disponibilite = "Disponible";
        $id_disponible = "text-bg-success";
    }elseif($statut_livre == "INDISPONIBLE"){
        $disponibilite = "Indisponible";
        $id_disponible = "text-bg-danger";
    }elseif($statut_livre == "DEJA_EMPRUNTE"){
        $disponibilite = "Déjà Emprunté";
        $id_disponible = "text-bg-info";
    }elseif($statut_livre == "DEJA_RESERVE"){
        $disponibilite = "Déjà Réservé";
        $id_disponible = "text-bg-danger";
    }else{
        $disponibilite = "Erreur";
        $id_disponible = "text-bg-danger";
    }

    //echo $image_alt;
?>




    <div class="card mb-3" style="max-width: 800px;">
        <div class="row g-0">
            <div class="col-md-3 p-2">
                <img  class="img-fluid rounded object-fit-cover h-100" alt=<?php echo "\"" . $image_alt . "\"";?> src=<?php echo "\"" . $image_source_medium . "\""; ?> onclick="afficher_ecran_emprunt_reserve('<?php echo($isbn)?>')"></img>
            </div>
            <div class="col-md-9">
                <div class="card-body p-4">
                    <div class="d-flex v-box justify-content-between align-items-center mb-3">
                        <h3 class="card-title mb-0 text-primary fw-bold" id="titre-<?php echo($isbn); ?>"><?php echo($titre); ?></h3>
                        <span class="badge px-3 py-2 rounded-pill <?php echo $id_disponible; ?>">
                            <?php
                                echo $disponibilite;
                            ?>    
                        </span>
                    <!--   
                        <span class="badge text-bg-info px-3 py-2 rounded-pill">
                            Déjà emprunté
                        </span>

                        <span class="badge text-bg-danger px-3 py-2 rounded-pill">
                            Indisponible
                        </span>
                    -->
                    </div>
                    <p class="card-text"><small class="text-body-secondary">
                        <?php echo $etagere_auteur_editeur; ?>
                    </small></p>
                    <p class="card-text text-muted mb-4">
                            <?php echo $description ?> 
                    </p>
                    <div class="d-flex gap-3 mb-4 justify-content-end">

                        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#bigDisplay" data-bs-whatever="<?php echo($isbn)?>">Détails</button>
                       
                    </div>
                </div>
            </div>
        </div>

        <div id="hidden-etagere-auteur-editeur">
            <div id="editeur-<?php echo($isbn);?>"><?php echo($editeur) ?></div>
            <?php 
            get_div_all_auteur($all_auteurs, $isbn);
            get_div_all_etagere($all_id_etagere, $isbn); 
            ?>
            <div class="disponible-reserve-div-article <?php echo $id_disponible ?>" id="disponibilite-<?php echo($isbn) ?>">
                <?php echo $disponibilite ?>
            </div>
        </div>
        <p class="description-complete-cachee" id="description-complete-<?php echo($isbn) ?>"> <?php echo $description_complete ?>  </p>
           
    </div> 


<?php
}
?>

<?php
//Display a book record in the horizontal format given an isbn in entry.
function display_small_vertical_from_ibsn($isbn) {
    $titre = "";
    $description = "";
    $titre = get_titre_livre($isbn);
    if($titre != null){
        $description_complete = get_description_livre($isbn);
        $description = mb_strimwidth($description_complete, 0, 430, "...");
        $image_source_medium = get_medium_cover_url($isbn);
        $image_source_large = get_large_cover_url($isbn);
        $image_alt = "Couverture du livre ".$titre;
        //Concatenate all authors name
        $auteur = "";
        $all_auteurs = get_auteurs_from_isbn($isbn);
        if(isset($all_auteurs)){
            for($i=0;$i<sizeof($all_auteurs);$i+=1){
                $auteur_olid = $all_auteurs[$i];
                $auteur_name = get_auteur_from_OLID($auteur_olid);
                if(isset($auteur_name)){
                    if($i>0){
                        $auteur = $auteur . "<br>";
                    }
                    $auteur = $auteur . $auteur_name;
                }
            }
        }
        $auteur = mb_strimwidth($auteur,0,40,"...");

        $titre_display = mb_strimwidth($titre,0,50,"...");
        //Get editeur name
        $editeur = get_editeur_livre($isbn);
        //Get disponibility
        $is_disponible = is_disponible_from_isbn($isbn);
        //Get etagère
        $all_id_etagere = get_all_id_etagere($isbn);
        $chaine_etagere_concaténée = "";
        for($i=0;$i<sizeof($all_id_etagere);$i+=1){
            $chaine_etagere_concaténée = $chaine_etagere_concaténée . $all_id_etagere[$i] . ", ";
        }
        if($chaine_etagere_concaténée == ""){
            $chaine_etagere_concaténée = "N/A";
        }
        
        $etagere_id = $chaine_etagere_concaténée;
    }else{
        $titre = "ISBN " . $isbn . " <br>NON TROUVE DANS LA DB.";
        $titre_display = $titre;
        $image_source_medium = get_medium_cover_url($isbn);
        $image_source_large = get_large_cover_url($isbn);
        $image_alt = "Couverture du livre qui a comme isbn : ".$isbn." non trouvée";
        $etagere_auteur_editeur = "";
        $etagere_id = "N/A, ";
        $auteur = "N/A";
        $description = "Lorem ipsum dolor sit amet consectetur adipisicing elit. Laborum optio tempore reiciendis laudantium obcaecati, bLorem ipsum dolor sit amet consectetur adipisicing elit. Laborum optio tempore reiciendis laudantium obcaecati, bLorem ipsum dolor sit amet consectetur adipisicing elit. Laborum optio tempore reiciendis laudantium obcaecati, blanditiis quasi quisquam officia adipisci possimus? Itaque soluta nobis fugit corporis, iure repellendus quas veritatis eveniet.";
        $description = mb_strimwidth($description,0,430,"...");
        $description = "Faites attention a emprunter uniquement des livres d'Alexandriie et de ne pas prendre ceux du Baka. <br> Demander a un ADMIN d'Alexandriie d'ajouter votre livre !";
        $description_complete = $description;
        $is_disponible = false;
    }

    $disponibilite = "";
    $id_disponible = "";

    if($is_disponible){
        $disponibilite = "Disponible";
        $id_disponible = "disponible-div-article";
    }else{
        $disponibilite = "Indisponible";
        $id_disponible = "indisponible-div-article";
    }

    //echo $image_alt;
?>


<div class="card" style="width: 14rem;">
    <!-- can be use to retrive image using CORS request. crossorigin="use-credentials/anonymous"-->
    <img class="card-img-top mt-2" alt=<?php echo "\"" . $image_alt . "\"";?> src=<?php echo "\"" . $image_source_medium . "\""; ?> onclick="afficher_ecran_emprunt_reserve('<?php echo($isbn)?>')"></img>
    
    <div class="card-body" >
        <h5 class="card-title"><?php echo $titre_display; ?></h5>

        <p class="card-text"><?php echo $auteur; ?></p>
    
        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#bigDisplay" data-bs-whatever="<?php echo($isbn)?>">Détails</button>

    </div>
    <p class="description-complete-cachee" id="description-complete-<?php echo($isbn) ?>"> <?php echo $description_complete ?>  </p>
    <div id="hidden-etagere-auteur-editeur">
        <h3 id="titre-<?php echo($isbn);?>"><?php echo $titre; ?></h3>
        <div id="editeur-<?php echo($isbn);?>"><?php echo($editeur) ?></div>
        <?php 
        get_div_all_auteur($all_auteurs, $isbn);
        get_div_all_etagere($all_id_etagere, $isbn); 
        ?>
        <div class="disponible-reserve-div-article <?php echo $id_disponible ?>" id="disponibilite-<?php echo($isbn) ?>"><?php echo($disponibilite) ?></div>
    </div>
</div>


<?php
}

?>


<?php
//Display a book record in the horizontal format given an isbn in entry.
function display_multiple_small_vertical_from_ibsn($titre_section, $isbn_arr) {
    
?>


<article class="container py-5">
    <h2 class="h2 text-center"><?php echo($titre_section) ?></h2>
    
    <div class="row justify-content-center g-4">
            <?php 
                for($i = 0;$i<sizeof($isbn_arr);$i+=1){
                    ?>
                    <?php    
                        display_small_vertical_from_ibsn($isbn_arr[$i]);
                    ?>
                    <?php
                } 
            ?>


    </div>
</article>

<?php
}

?>



<!-- Modal -->
<div class="modal fade" id="bigDisplay" tabindex="-1" aria-labelledby="bigDisplay" aria-hidden="true">
  <div class="modal-dialog modal-xl modal-dialog-scrollable">
    <div class="modal-content">
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="bigDisplayLabel">Emprunter ou Réserver un livre</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body row">
        <div class="col-md-3" id="couverture-auteur-editeur">
            <img class="img-fluid rounded object-fit-cover" id="image-reservation">
        </div>

        <div id="big-display-auteur-editeur" class="col-md-3">
            <div class="disponible-reserve-div-article" id="disponible-reserve-big-display">
                <h4 id="small-disponible-ou-pas-big-display">DISPONIBLE ou PAS</h4>    
            </div>
            Etagères : 
            <div id="etagere-container-big-display">
                <div class="etagere-big-display">Et. 1,</div>
                <div class="etagere-big-display">Et. 2,</div>
                <div class="etagere-big-display">Et. 3</div>
            </div>
            Auteurs :
            <div id="auteur-container-big-display"> 
                <div class="auteur-big-display">auteur 1</div>
                <div class="auteur-big-display">auteur 2</div>
                <div class="auteur-big-display">auteur 3</div>
                <div class="auteur-big-display">auteur 4</div>

            </div>
            Editeur :
            <div id="editeur-container-big-display"> 
                <div class="editeur-big-display" id="editeur-big-display">Editeur</div>
            </div>
        </div>
        <div id="main-body-big-display" class="col-md-6">
            <div class="titre" id="titre-big-emprunt">
                Titre
            </div>
            <div class="description-p-article" id="description">
                Lorem ipsum dolor sit amet consectetur adipisicing elit. Fugiat officia, recusandae molestias laborum in, repellendus deserunt aliquid nam aperiam itaque modi atque. Ab similique voluptatum omnis sit porro, deserunt vel.
            </div>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="bouton-big-display btn btn-primary" disabled="false" id="big-display-emprunt-button" onclick="bouton_big_display_emprunt_clicked()">
            Emprunter
        </button>
      </div>
    </div>
  </div>
</div>





<script src="../js/book_display.js" defer></script>

