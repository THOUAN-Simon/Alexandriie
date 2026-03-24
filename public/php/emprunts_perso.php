
<?php
  require_once __DIR__ . "/book_display.php";
  require_once __DIR__ . "/utils.php";      
?>


<!DOCTYPE html>
<?php
  include "head.php";       
?>
<html>

<link rel="stylesheet" href="../css/emprunt_perso.css">

<body>

<?php
require_once "header.php";
?>



<div id="main-content-emprunt">
  <?php
  if($is_connected and $is_admin){
    ?>
    <div class="container">
      <form method="get">
        <select class="form-select mb-3" name="fariseID" id="select-categorie">
            <!-- use the selected keyword to make an element selected -->
            <option value="">---Selectionner l'ARISEID pour voir les emprunts---</option>
            <!-- Display every category that exist -->
            <?php 
                $liste_categorie = get_all_arise_id();
                $current_selected = "";
                if(isset($_GET) and isset($_GET["fariseID"])){
                  $current_selected = $_GET["fariseID"];
                }
                for($i=0;$i<sizeof($liste_categorie);$i+=1){
                    $cat = $liste_categorie[$i];
                    $is_selected = "";
                if(strcmp($cat, $current_selected) == 0){
                        $is_selected = " selected=\"\"";
                    }
                    echo "<option " . $is_selected ." >" . $cat . "</option>";
                }
            
            ?>
        </select> 
        <input class="btn btn-primary" type="submit" id="submit-form-button" value="Afficher emprunts">
      </form>

    </div>
    <?php
  }
  ?>


  <div class="grid">
    <?php 
      
      $isbn_arr = [];
      if($is_connected and $is_admin and isset($_GET) and isset($_GET["fariseID"])){
        $isbn_arr = get_emprunt_from_ariseID($_GET["fariseID"]);
        for($i = 0;$i<sizeof($isbn_arr);$i+=1){
          display_small_vertical_from_ibsn($isbn_arr[$i]);
        } 
      }
      elseif($is_connected){
        $isbn_arr = get_emprunt_from_ariseID($identifiant);
        for($i = 0;$i<sizeof($isbn_arr);$i+=1){
          display_small_vertical_from_ibsn($isbn_arr[$i]);
        } 
      }
    
    ?>
  </div>

</div>

<div style="flex:1;"></div>

<?php
include "footer.php";                
?>

</body>
</html>