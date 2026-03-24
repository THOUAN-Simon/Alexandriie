<!DOCTYPE html>
<?php
$title = "Alexandriie";                   
require_once "head.php";                 
?>

<html>

<?php
include "header.php";
?>

<?php 
include "book_display.php";
?>

<link rel="stylesheet" href="../css/scan_livre.css">

<?php 
    require_once "wraper_openlibrary.php";

    //fichiers de config
    require_once __DIR__ . '/../config.php';      // ← vers html/config.php
    require_once __DIR__ . "/sql_wraper.php";
    require_once __DIR__ . "/utils.php";

?>

<body>


<!-- RESULTAT ENREGISTREMENT -->
<?php 
    function show_result($isbn){
?>
<!-- ENREGISTREMENT SECTION -->
<div id="affichage-livre-scanned">

    <?php
        display_book_horizontal_from_ibsn($isbn);
    ?>

    <?php 
    if ($GLOBALS["is_admin"]){
        $all_data = get_all_book_info_from_openlibrary($_GET["isbn-recherche"]);

        // On vérifie qu'on a les infos sur l'oeuvre avec l'exemplaire.
        if (isset($all_data)) {
            $book = $all_data["data_work"];
            $titre_trouve = $book['title'];
            if(isset($all_data["data_isbn"]["publishers"]) and isset($all_data["data_isbn"]["publishers"][0])){
                $editeur = $all_data["data_isbn"]["publishers"][0];
            }else{
                $editeur = "No editor found.";
            }
            //echo "<br>Editeur : " . $editeur;
            $all_auteurs = $all_data["data_auteurs"];
            $cover_source = $all_data["data_cover"]["M"];
            
            //echo "<h2>Titre : " . ($titre_trouve ?? 'Titre inconnu') . "</h2>";
            if(isset($all_auteurs)){
                $nombre_auteur = sizeof($all_auteurs);
            }else{
                $nombre_auteur = 0;
            }
            for($i=0;$i<$nombre_auteur;$i+=1){
                $auteur = $all_auteurs[$i];
                $auteur_name = $auteur["name"];
                //echo "<p>Auteur(s) : " . (isset($auteur_name) ? $auteur_name : 'Auteur inconnu') . "</p>";
            }

            // Afficher la couverture si disponible
            if (isset($cover_source)) {
                //echo "<img src='" . $cover_source . "' alt='Couverture du livre'>";
            }
            
            if(array_key_exists("description",$book)){
                $description = $book["description"];
                if(isset($description)){
                    //echo "<p>Description : " . $description . "</p>";
                }
            }else{
                $description = "No Description";
            }

            $courverture_s = $all_data["data_cover"]["S"];
            $courverture_m = $all_data["data_cover"]["M"];
            $courverture_l = $all_data["data_cover"]["L"];
        }else{
            //echo "<p style='color:red;'>Aucun livre trouvé pour cet ISBN.</p>";
            $titre_trouve = "";
            $editeur = "";
            $nombre_auteur = 0;
            $description = "";
            $courverture_s = "";
            $courverture_m = "";
            $courverture_l = "";
        }
    ?>
    
    <div id="formulaire-insertion-livre">
        <form method="post" class="col-md-9">
            <h4 class="h4">Infos déjà trouvées</h4>
            <div id="isbn-exemplaire">
                <label class="form-label" for="fisbn">ISBN : </label>
                <input class="form-control" type="text" id="fisbn" name="fisbn" value="<?php echo $isbn ?>">
            </div>
            <div id="titre-exemplaire">
                <label class="form-label" for="ftitre">Titre : </label>
                <input class="form-control" type="text" id="ftitre" name="ftitre" value="<?php echo $titre_trouve ?>" required>
            </div>
            <div id="editeur-exemplaire">
                <label class="form-label" for="fediteur">Editeur : </label>
                <input class="form-control" type="text" id="fediteur" name="fediteur" value="<?php echo $editeur ?>">
            </div>
            

            <div id="prenom-nom-auteur-section">
                <div>
                    <label class="form-label" for="fauteur-number">Nombres d'auteurs :</label>
                    <input class="form-control" type="text" id="fauteur-number" name="fauteur-number" value="<?php echo $nombre_auteur ?>">
                </div>

                <?php
                    for($i=0;$i<$nombre_auteur;$i+=1){
                ?>
                <div>
                    <label class="form-label" for="fname<?php echo $i ?>">Auteur name : </label>
                    <input class="form-control" type="text" id="fname<?php echo $i ?>" name="fname<?php echo $i ?>" value="<?php echo $all_auteurs[$i]["name"] ?>">
                    <?php
                    $auteur_ol_id = $all_auteurs[$i]["key"];
                    ?>
                    <label class="form-label" for="folidauteur<?php echo $i ?>">Auteur OLID : </label>
                    <input class="form-control" type="text" id="folidauteur<?php echo $i ?>" name="folidauteur<?php echo $i ?>" value="<?php echo $auteur_ol_id ?>">
                </div>

                <?php
                    }  
                ?>
            </div>
            
            <div id="description">
                <label class="form-label" for="fdescription">Description : </label>
                <textarea class="form-control " type="text" id="fdescription" name="fdescription" rows="3"><?php echo $description ?></textarea>
            </div>

            <div id="couvertures-url">
                <label class="form-label" for="fcouverture-small">Couverture S : </label>
                <input class="form-control" type="text" id="fcouverture-small" name="fcouverture-small" value="<?php echo $courverture_s ?>">
                <label class="form-label" for="fcouverture-medium">Couverture M : </label>
                <input class="form-control" type="text" id="fcouverture-medium" name="fcouverture-medium" value="<?php echo $courverture_m ?>">
                <label class="form-label" for="fcouverture-large">Couverture L : </label>
                <input class="form-control" type="text" id="fcouverture-large" name="fcouverture-large" value="<?php echo $courverture_l ?>">
            </div>



            <h4 class="h4">Infos supplémentaires</h4>

            <div id="exemplaire-id-section">
                <label class="form-label" for="fid_rangement">ID de l'étagère de rangement (1-18) : </label>
                <input class="form-control" type="number" id="fid_rangement" name="fid_rangement" value="1" required><br>
            </div>

            <div id="etat-status-section">
                <div>
                    <label class="form-label" for="fetat">Etat de l'exemplaire :</label>
                    <select class="form-select" type="text" id="fetat" name="fetat" required>
                        <option selected value="">---Select a Category---</option>
                        <option>Neuf</option>
                        <option>Bon état</option>
                        <option>Usé</option>
                    </select> 
                </div>
                <div>
                    <label class="form-label" for="fstatus">Status de l'exemplaire :</label>
                    <input class="form-control" type="text" id="fstatus" name="fstatus" value="Disponible">  
                </div>
            </div>

            <input class=" btn btn-primary m-2" type="submit" id="submit-form-button" value="Ajouter l'exemplaire à la bibliothèque.">
        </form>
    </div>

    <?php 
    }
    ?>
    
</div>

<?php 
    }

    if(isset($_GET) and isset($_GET["isbn-recherche"])){
        $isbn_brut = $_GET["isbn-recherche"];
        if( is_numeric($isbn_brut)){
            show_result($isbn_brut);
        }
    }
?>

<!-- RECEPTION DE LA REQUETE POST DU FORM -->
<?php
    if($GLOBALS["is_admin"] and isset($_POST) and isset($_POST["ftitre"])){
        echo "INSERTION DE LIVRE EN COURS";
        $titre = $_POST["ftitre"];
        $editeur = $_POST["fediteur"];
        $isbn = $_POST["fisbn"];
        $nombre_auteur = $_POST["fauteur-number"];
        

        //get_auteur_from_id()

        $description = $_POST["fdescription"];
        $small_cover = $_POST["fcouverture-small"];
        $medium_cover = $_POST["fcouverture-medium"];
        $large_cover = $_POST["fcouverture-large"];
        
        $id_rangment = $_POST["fid_rangement"];
        $etat_exemplaire = $_POST["fetat"];
        $status_livre = $_POST["fstatus"];

        //Récupéré l'Id de rangmeent et le nombre d'exemplaire.

        if(!isset($titre) or $titre == ""){
            echo "<p style='color:red;'>Titre non remplis.</p>";
            exit;
        }

        if(get_titre_livre($isbn) === null){        
            insert_book_titre_description($isbn, $titre, $editeur, $description);
        }


        if(get_titre_livre($isbn) !== null){        
            insert_new_exemplaire($isbn, $etat_exemplaire, $id_rangment);
        }
        //Saving the covers of diferent sizes.
        $target_base_cover_storage = dirname(__DIR__) . '/couvertures/';
        
        $small_cover_download_result = false;
        $path_small_cover = $target_base_cover_storage . "small/" . $isbn . ".jpg";
        if ( isset($small_cover) and $small_cover != "" and ((! file_exists($path_small_cover)) and file_put_contents($path_small_cover, file_get_contents($small_cover))))
        {
            $small_cover_download_result = true;
        }

        $medium_cover_download_result = false;
        $path_medium_cover = $target_base_cover_storage . "medium/" . $isbn . ".jpg";
        if( (isset($medium_cover)) and $medium_cover != "" and (! file_exists($path_medium_cover) and file_put_contents($path_medium_cover, file_get_contents($medium_cover))))
        {
            $medium_cover_download_result = true;
        }

        $large_cover_download_result = false;
        $path_large_cover = $target_base_cover_storage . "large/" . $isbn . ".jpg";
        if ((isset($large_cover)) and $large_cover != "" and ((! file_exists($path_large_cover)) and file_put_contents($path_large_cover, file_get_contents($large_cover))))
        {
            $large_cover_download_result = true;
        }

        
        //Récupérer les auteurs
        $auteur_deja_dans_la_db = get_auteurs_from_isbn($isbn);
        for($i=0;$i<$nombre_auteur;$i+=1){
            $auteur_name = $_POST["fname".$i];
            $auteur_olid = $_POST["folidauteur".$i];
            if(get_auteur_name_from_OLID($auteur_olid) == null){
                insert_auteur($auteur_name, $auteur_olid);
            }
            //Relier l'auteur au livre.
            $auteur_name = get_auteur_name_from_OLID($auteur_olid);
            $auteur_deja_dans_la_db = get_auteurs_from_isbn($isbn);
            if(isset($auteur_name)){
                $est_dansla_db = false;
                if(isset($auteur_deja_dans_la_db)){
                    for($i=0;$i<sizeof($auteur_deja_dans_la_db);$i+=1){
                        if($auteur_olid == $auteur_deja_dans_la_db[$i]){
                            $est_dansla_db = true;
                        }
                    }
                }
                if(!$est_dansla_db){
                    insert_auteur_for_isbn($isbn,$auteur_olid);
                }
            }
        }

        display_book_horizontal_from_ibsn($isbn);
    }
?>

<!-- SCANNER SECTION -->

<div id="scanner-container">
<h2 style="text-align: center;">Scanner Code-Barres avec Quagga2</h2>

<script src="../node_modules/@ericblade/quagga2/dist/quagga.js"></script>

<div id="scanner">
</div>

<div id="result">En attente de détection...</div>



<div id="button-container">
    <button class="btn btn-primary" id="start-scan-button" onclick="start_quagga()">
        Start Scan
    </button>

    <form method="get" id="form-isbn">
        <input class="form-control" type="number" name="isbn-recherche" id="text-book-isbn-contain" value="9780140328721" placeholder="ISBN"/><br>
        <input class="btn btn-primary" type="submit" value="Rechercher Livre" id="submit-button"></input>
    </form>
</div>
</div>


<div style="flex:1;"></div>


<script src="../js/scan_livre.js" defer></script>

</body>
<?php
include "footer.php";
?>


</html>
    