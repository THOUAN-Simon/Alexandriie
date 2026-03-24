<?php
    require_once __DIR__ . "/utils.php"
?>

<?php
if($_SERVER['REQUEST_METHOD'] === 'POST'){
    header('Content-Type: application/json');
    ob_clean(); // vide toute sortie précédente

    if($is_connected){
        //Faire des chamaneries sql pour tenter d'emprunter le livre
        if(! $identifiant){
            echo json_encode(["success" => false, "message" => "ARISE ID NON TORUVE."]);
        }
        //On essaye de réserver un livre en même temps
        $isbn = $_POST['isbn'] ?? '';
        if($isbn){

            //echo json_encode(["success" => false, "message" => $isbn . " - " .$identifiant]);
            if(is_disponible_from_isbn($isbn)){
                $res = emprunter_isbn_from_ariseid($isbn, $identifiant);
                if($res){
                    echo json_encode(["success" => true, "message" => "Livre emprunté avec succès".$res]);
                }else{
                    echo json_encode(["success" => false, "message" => "echec de l'emprunt du livre."]);
                }
            }
            else{
                echo json_encode(["success" => false, "message" => "Le livre est déjà emprunté."]);
            }
        }else{
            echo json_encode(["success" => false, "message" => "ISBN non donné."]);            
        }
        
    }else{
        //Giga fail en mode t pas connecté bro wtf
        echo json_encode(["success" => false, "message" => "Pas connecté."]);
    }
}
?>