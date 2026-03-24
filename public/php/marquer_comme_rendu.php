<?php
    require_once __DIR__ . "/utils.php"
?>

<?php
if($_SERVER['REQUEST_METHOD'] === 'GET'){
    header('Content-Type: application/json');
    ob_clean(); // vide toute sortie précédente

    if($is_connected and $is_admin){
        //Faire des chamaneries sql pour tenter d'emprunter le livre
        if(! $identifiant){
            echo json_encode(["success" => false, "message" => "ARISE ID NON TORUVE."]);
        }
        //On essaye de réserver un livre en même temps
        $isbn = $_GET['isbn'] ?? '';
        if($isbn){

            $res = marquer_comme_rendu($isbn);
            if($res){
                echo json_encode(["success" => true, "message" => "Livre marqué comme rendu avec succès".$res]);
            }else{
                echo json_encode(["success" => false, "message" => "echec du rendu du livre."]);
            }
            
        }else{
            echo json_encode(["success" => false, "message" => "ISBN non donné."]);
        }
        
    }else{
        //Giga fail en mode t pas connecté bro wtf
        echo json_encode(["success" => false, "message" => "Pas connecté ou pas admin."]);
    }
}
?>