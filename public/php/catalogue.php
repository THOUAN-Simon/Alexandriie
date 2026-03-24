
<?php
    require_once(__DIR__ . "/book_display.php");
    require_once(__DIR__ . "/wraper_openlibrary.php");
    $requete_en_cours = false;

    $titre_display = "";

    $titre_get = "";
    $auteur_display = "";
    $editeur_display = "";
    $isbn = "";
    $requete_rendre_livre_en_cours = false;
    $is_random_output=false;
    if(isset($_GET) and isset($_GET["frangement"]) and $is_admin){
        $isbn_res_array = get_livre_en_rangement();
        $requete_en_cours = true;
        $requete_rendre_livre_en_cours = true;
    }else{
        if(key_exists('ftitre',$_GET)){
            if($_GET['ftitre']){
                $titre_get = htmlspecialchars($_GET['ftitre']);
                $titre_display = htmlspecialchars($_GET['ftitre']);
                $requete_en_cours = true;
            }
        }

        $auteur_get = "";
        if(key_exists('fauteur',$_GET)){
            if($_GET['fauteur']){
                $auteur_get = htmlspecialchars($_GET['fauteur']);
                $auteur_display = htmlspecialchars($_GET['fauteur']);
                $requete_en_cours = true;
            }
        }

        $editeur_get = "";
        if(key_exists('fediteur',$_GET)){
            if($_GET['fediteur']){
                $editeur_get = htmlspecialchars($_GET['fediteur']);
                $editeur_display = htmlspecialchars($_GET['fediteur']);
                $requete_en_cours = true;
            }
        }

        if(key_exists('fisbn',$_GET)){
            if($_GET['fisbn']){
                $isbn = htmlspecialchars($_GET['fisbn']);
                $isbn = htmlspecialchars($_GET['fisbn']);
                $requete_en_cours = true;
            }
        }
        
        $isbn_res_array = [];

        if($requete_en_cours){
            $isbn_res_array = [];
            $isbn_res_array = mega_recherche_isbn($isbn, $titre_get, $auteur_get, $editeur_get);
        }else{
            $all_isbn = get_all_isbn();
            $rand_keys = array_rand($all_isbn, 5);
            for($i=0;$i<sizeof($rand_keys);$i+=1){
                array_push($isbn_res_array, $all_isbn[$rand_keys[array_keys($rand_keys)[$i]]]);
            }
            $is_random_output=true;
        }
    }
?>


<!DOCTYPE html>
<?php
$title = "Alexandriie";                   
include "head.php";                 
?>
<html>
<link rel="stylesheet" href="../css/catalogue.css">

<body>

<?php
include "header.php";
?>


<div class="m-4 bg-white dark-bg d-flex justify-content-center align-items-center vh-100 px-5">
    <div class="border shadow-sm p-4">
        <h3 class="h3">Rechercher un livre : </h3>
        <form method="get">
            <div id="titre-catalogue">
                <label class="form-label" for="ftitre">Titre du livre : </label>
                <input class="form-control" type="text" id="ftitre" name="ftitre" value="<?php echo $titre_display ?>" autofocus><br>
            </div>

            <div id="auteur-editeur-filtres">
                <div>
                    <label class="form-label" for="fauteur">Auteur :</label>
                    <input class="form-control" type="text" id="fauteur" name="fauteur" value="<?php echo $auteur_display ?>">
                </div>
                <div>
                    <label class="form-label" for="fediteur">Editeur :</label>
                    <input class="form-control" type="text" id="fediteur" name="fediteur"  value="<?php echo $editeur_display ?>">  
                </div>
                <div>
                    <label class="form-label" for="fisbn">ISBN :</label>
                    <input  class="form-control" type="number" id="fisbn" name="fisbn" value="<?php echo $isbn_display ?>"><br>
                </div>
            </div>
            
            <div id="submit-button-box">
                <input class="btn btn-primary" type="submit" id="submit-form-button" value="Rechercher">
            </div>
        </form>

        <?php 
        // Permettre d'afficher les livre en train d'être rendu.
        if($is_admin){
            ?>
            <form method="get">
                <div id="submit-button-box">
                    <input type="text" id="frangement" name="frangement" value="true" style="display: none;">
                    <input class="btn btn-primary" type="submit" id="submit-form-button" value="Afficher livre en-rangement">
                </div>
            </form>
        <?php
        }
        ?>

    </div>
</div>


<div class="m-4  bg-white dark-bg d-flex justify-content-center align-items-center px-10">
    <div class="border text-bg-light shadow-sm p-4">
        <?php 
            if(($requete_en_cours and $isbn_res_array != []) or $isbn_res_array != []){
                ?>
            <div id="n-resultat-recherche">
                <?php 
                    if(! $is_random_output){
                ?>
                    <h5><div class="badge text-bg-info">Nombre de Résultat : <?php echo sizeof($isbn_res_array) ?></div></h5>
                <?php 
                    }else{
                ?>
                    <h5><div class="badge text-bg-info"><?php echo sizeof($isbn_res_array) ?> livres aléatoires.</div></h5>
                <?php
                    }
                ?>
            </div>

        <?php
                for($i=0;$i<sizeof($isbn_res_array);$i+=1){
                    display_book_horizontal_from_ibsn($isbn_res_array[$i],$requete_rendre_livre_en_cours);
                }
            }else{
                //Pas de résultat
                ?>
                <div id="n-resultat-recherche">
                    <h5><div class="badge text-bg-danger">Pas de résultat trouvé !</div></h5>
                </div>
            <?php
            }
        
        ?>

    </div>
</div>

<div style="flex:1;">

</div>
<?php
include "footer.php";                
?>

</body>
</html>
