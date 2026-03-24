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
            if(is_emprunte_par_soi($isbn)){
                $res = rendre_livre_from_isbn($isbn, $identifiant);
                if($res){
                    echo json_encode(["success" => true, "message" => "Livre rendu avec succès".$res]);
                }else{
                    echo json_encode(["success" => false, "message" => "echec du rendu du livre."]);
                }
            }
            else{
                echo json_encode(["success" => false, "message" => "Le livre n'est pas emprunté par soi." . $GLOBALS["identifiant"]]);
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