<?php
    //error_reporting(E_ALL);
    //ini_set('display_errors', 1);

    // Inclure l'autoloader de Composer
    require_once '../vendor/autoload.php';
    use GuzzleHttp\Client;

    // Take an ISBN and return a array containing all data fetched from openlibrary.
    // Contient toute les données récupéré au fur et a mesure des requetes.
    // "data_isbn" contient le resultat de la requete avec isbn (une édition particulière de l'oeuvre).
    // "data_work" contient le resultat de la requete sur l'oeuvre en général.
    // "data_auteurs" contient un array des auteurs ayant écrit le livre.
    // "data_cover" contient le resultat de la requete sur la couverture. under "S","M" and "L" urls.
    function get_all_book_info_from_openlibrary($isbn_to_searsh){
        // Contient toute les données récupéré au fur et a mesure des requetes.
        // "data_isbn" contient le resultat de la requete avec isbn (une édition particulière de l'oeuvre).
        // "data_work" contient le resultat de la requete sur l'oeuvre en général.
        // "data_auteurs" contient un array des auteurs ayant écrit le livre.
        // "data_cover" contient le resultat de la requete sur la couverture.
        $all_data = [];

        //Faire requete a correcte API pour obtenir le titre, isbn et prenom + nom auteur du livre.
        // Initialiser le client HTTP
        $client = new Client();

        // Faire une requête GET vers l'API OpenLibrary
        try {
            $response_isbn = $client->request('GET', "https://openlibrary.org/isbn/$isbn_to_searsh.json");
        } catch (GuzzleHttp\Exception\ClientException $e) {
            echo "<br>ISBN NON TROUVE DANS OPEN LIBRARY<br>";
        }
        //GuzzleHttp\Exception\ClientException
        // Décoder la réponse JSON
        if(isset($response_isbn)){
            $data_isbn = json_decode($response_isbn->getBody(), true);

            $all_data["data_isbn"] = $data_isbn;
        }
        // On vérifie que on a une réponse.
        if (isset($data_isbn)) {
            $work_url = $data_isbn["works"][0]["key"];
            //echo $work_url."<br>";
            //echo "https://openlibrary.org$work_url.json";
            //On fait une requete pour obtenir les infos sur l'oeuvre et pas que l'exemplaire.
            $response_work = $client->request('GET', "https://openlibrary.org$work_url.json");
            $data_work = json_decode($response_work->getBody(), true);

            $all_data["data_work"] = $data_work;
            
            // On récupère les auteurs associés au livre.
            $author_id_array = $data_isbn["authors"];
            if(isset($author_id_array)){
                // Construction de la big requete pour obtenir les auteurs
                // Voir exemple sur : https://openlibrary.org/dev/docs/api/authors under "batch request" under "data on individual author"
                $author_request = "(";
                for($i=0;$i<sizeof($author_id_array);$i+=1){
                    $author_to_add = "";
                    if($i>0){
                        $author_to_add = $author_to_add . "+OR+";
                    }
                    $author_to_add = $author_to_add . "%2Fauthors%2F";

                    $author_url = $author_id_array[$i]["key"];
                    // L'attribut $author_url est de la forme /authors/ID_DE_LAUTEUR
                    $author_to_add = $author_to_add . explode("/",$author_url)[2];
                    // On ajoute l'idée de l'auteur a la fin
                    $author_request = $author_request . $author_to_add;
                }
                $base_author_requete = "https://openlibrary.org/search/authors.json?q=key%3A";
                $author_request = $author_request . ")";
                //echo "<br> Request : <br>" . $author_request . "<br>";
                $full_author_requete = $base_author_requete . $author_request;
                //echo "<br> Full Requete : <br>" . $full_author_requete . "<br>";
                // faire la grosse requête pour obtenir tout les auteurs.
                $response_author = $client->request('GET', "$full_author_requete");
                $data_author = json_decode($response_author->getBody(), true);
                // On vérifie la réponse de la grosse requete
                if(isset($data_author)){
                    $number_author_found = $data_author["numFound"];
                    if($number_author_found>0){
                        $author_array = $data_author["docs"];
                        for($i=0;$i<sizeof($author_array);$i+=1){
                            $data_author = $author_array[$i];
                            //echo "<br>";
                            //echo "name : " . $data_author["name"];
                            if(isset($data_author["fuller_name"])){
                                echo "<br>"."fuller_name : " . $data_author["fuller_name"];
                            }
                        }
                    }
                }

                if(isset($author_array)){
                    $all_data["data_auteurs"] = $author_array;
                }
            }
            // récupérer la couverture du livre.
            // Voir doc : https://openlibrary.org/dev/docs/api/covers

            $image_url_small = "https://covers.openlibrary.org/b/isbn/$isbn_to_searsh-S.jpg";
            $image_url_medium = "https://covers.openlibrary.org/b/isbn/$isbn_to_searsh-M.jpg";
            $image_url_large = "https://covers.openlibrary.org/b/isbn/$isbn_to_searsh-L.jpg";
            $all_data["data_cover"] = [];
            $all_data["data_cover"]["S"] = $image_url_small;
            $all_data["data_cover"]["M"] = $image_url_medium;
            $all_data["data_cover"]["L"] = $image_url_large;

            return $all_data;    
        }
        return null;
    }

?>