<?php
    require_once __DIR__ . "/utils.php"
?>

<?php
if($_SERVER['REQUEST_METHOD'] === 'GET'){
    header('Content-Type: application/json');
    ob_clean(); // vide toute sortie précédente

    //On essaye de réserver un livre en même temps
    $isbn = $_GET['isbn'] ?? '';
    if($isbn){
        $statut = get_statut_livre_from_isbn($isbn);
        
        echo json_encode(["success" => true, 
            "statut_livre" => $statut,
            ]);   
        
    }else{
        echo json_encode(["success" => false, "message" => "ISBN non donné."]);            
    }

}
?>