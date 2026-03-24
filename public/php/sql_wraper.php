<?php

    //Make SQL request or web request
    require_once __DIR__ . '/../config.php';      // ← vers html/config.php
    
    function get_conn(){
        if(isset($GLOBALS["conn_sql"])){
            return $GLOBALS["conn_sql"];
        }
        try {
            // Connexion à MySQL avec PDO
            $host = $GLOBALS["host"];
            $database = $GLOBALS["database"];
            $user = $GLOBALS["user"];
            $password = $GLOBALS["password"];
            $conn_sql = new PDO("mysql:host=$host;dbname=$database", $user, $password);
            // Configurer PDO pour lancer des exceptions en cas d'erreur
            $conn_sql->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            //echo "<script>console.log('database connected');</script>";
            $GLOBALS["conn_sql"] = $conn_sql;
            return $conn_sql;
        } catch (PDOException $e) {
                // En cas d'erreur, afficher un message et arrêter le script
            //echo "Connection failed: " . $e->getMessage();
            http_response_code(500);
            exit;
            return 0;
        }
    }
    /** 
     * @var array 
     * Contient toute les données récupéré dans la DB via ISBN pour éviter de faire des appel en double.
     * 
     * $isbn
     *    Titre
     *    Auteurs
     *      $i[0::sizeof(Auteurs)] (ID dans la DB de l'auteur)
     *    Description
     *    Disponible
     *    Editeur
     *    Exemplaires
     *       Etat
     *       Statut
     *       IdEtagere
     *    NombreGenre
     *      $i[0::NombreGenre]
     * 
     * Pour les auteurs, les choses sont un peu plus compliquées, on peut y accéder de 2 manière différentes, via OLID ou via ID de la DB.
     * Auteurs
     *   ID
     *     $id
     *       OLID
     *       NAME
     *   OLID
     *     $olid
     *       NAME
     *       ID
     * NEED TO CHANGE TO
     * Auteurs
     *   $olid
     *     NAME
    */
    $all_data = [];

    // Récupère le titre, l'éditeur et la description d'un livre grace a une requete SQL.
    function get_all_livre_info_from_sql($isbn){
        get_conn();
        $result = $GLOBALS['conn_sql']->prepare("CALL spc_get_LivreInfos(:isbn)");
        $result->execute([
            ':isbn' => $isbn,
            ]);

        if($result->rowCount() != 0){
            $row = $result->fetch(PDO::FETCH_ASSOC);
            //Store the data 
            if(! isset($GLOBALS['all_data'][$isbn])){
                $GLOBALS['all_data'][$isbn] = [];
            }
            $GLOBALS['all_data'][$isbn]["Titre"] = $row["Titre"];
            $GLOBALS['all_data'][$isbn]["Description"] = $row["LivreDescription"];
            $GLOBALS['all_data'][$isbn]["Editeur"] = $row["Editeur"];
            return $row;
        }else{
            return null;
        }
    }

    //Fait une requete SQL pour ajouter un ouvrage a la DB en précisant le titre, l'éditeur et la description du livre.
    function insert_book_titre_description($isbn, $titre, $editeur, $description){
        get_conn();
        $insert = $GLOBALS['conn_sql']->prepare("CALL spc_insert_Livre(:isbn, :titre, :editeur, :description)");
        $result = $insert->execute([
            ':isbn' => $isbn,
            ':titre' => $titre,
            ':editeur' => $editeur,
            ':description' => $description,
        ]);
        return $result;
    }

    //Renvoir le livre avec cet ISBN
    function get_livre($isbn){
        if( ! isset($GLOBALS['all_data'][$isbn]) or ! isset($GLOBALS['all_data'][$isbn]['Titre'])){
            // L'ajout de la recherche du titre n'a pas encore été faite.
            if(null == get_all_livre_info_from_sql($isbn)){
                //L'ajout a échoué.
                return null;
            }
        }
        // L'ajout du titre a été fait.
        return $GLOBALS['all_data'][$isbn];
    }

    //Renvoie le titre du livre avec cet ISBN.
    function get_titre_livre($isbn){
        $livre = get_livre($isbn);
        if($livre !== null){
            return $livre["Titre"];
        }
        return null;
    }

    //Renvoie la description du livre avec cet ISBN.
    function get_description_livre($isbn){
        $livre = get_livre($isbn);
        if($livre !== null){
            return $livre["Description"];
        }
        return null;
    }

    //Renvoie l'editeur du livre avec cet ISBN.
    function get_editeur_livre($isbn){
        $livre = get_livre($isbn);
        if($livre !== null){
            return $livre["Editeur"];
        }
        return null;
    }

    //Fait une requete SQL pour ajouter un nouvel exemplaire d'un livre avec cet ISBN en précisant l'était du livre et l'id du rangement.
    function insert_new_exemplaire($isbn, $etat_livre, $id_rangement){
        get_conn();
        $insert = $GLOBALS['conn_sql']->prepare("CALL spc_insert_ExemplaireLivre(:isbn, :etat, :rangement)");
        $result = $insert->execute([
            ':isbn' => $isbn,
            ':etat' => $etat_livre,
            ':rangement' => $id_rangement,
        ]);
        return $result;
    }
    
    //Fait une requete SQL a la DB pour récupéré l'état, le statut et l'IDEtagere de tout les exemplaires avec cet ISBN.
    function get_all_exemplaire_from_isbn($isbn){
        get_conn();
        $result = $GLOBALS['conn_sql']->prepare("CALL spc_get_Livre_etat_status_etagere(:isbn)");
        $result->execute([
            ':isbn' => $isbn,
            ]);

        if($result->rowCount() != 0){
            $row = $result->fetch(PDO::FETCH_ASSOC);
            //Store the data 
            if(! isset($GLOBALS['all_data'][$isbn])){
                $GLOBALS['all_data'][$isbn] = [];
            }
            $GLOBALS['all_data'][$isbn]["Exemplaires"] = [];
            $n_exemplaire = $result->rowCount();
            for($i=0;$i<$n_exemplaire;$i+=1){
                $GLOBALS['all_data'][$isbn]["Exemplaires"][$i] = [];
                
                $GLOBALS['all_data'][$isbn]["Exemplaires"][$i]["Etat"] = $row["EtatExemplaire"];
                $GLOBALS['all_data'][$isbn]["Exemplaires"][$i]["Statut"] = $row["StatutExemplaire"];
                $GLOBALS['all_data'][$isbn]["Exemplaires"][$i]["IdEtagere"] = $row["FkRangement"];

                if($i + 1 < $n_exemplaire){
                    $row = $result->fetch(PDO::FETCH_ASSOC);
                }
            }
            return $row;
        }else{
            return null;
        }
    }

    // Renvoie le nombre d'exemplaire de livre avec cet ISBN de la DB
    function get_nombre_exemplaire($isbn){
        if(! isset($GLOBALS['all_data'][$isbn]) or ! isset($GLOBALS['all_data'][$isbn]["Exemplaires"])){
            if(null == get_all_exemplaire_from_isbn($isbn)){
                return 0;
            }
        }
        return sizeof($GLOBALS['all_data'][$isbn]["Exemplaires"]);
    }

    //Renvoie le i-eme exemplaire d'un livre depuis son isbn
    function get_ieme_exemplaire($isbn,$i){
        if($i < 0 or $i >= get_nombre_exemplaire($isbn)){
            return null;
        }

        if(! isset($GLOBALS['all_data'][$isbn]) or ! isset($GLOBALS['all_data'][$isbn]["Exemplaires"]) or ! isset($GLOBALS['all_data'][$isbn]["Exemplaires"][$i])){
            if(null == get_all_exemplaire_from_isbn($isbn)){
                return null;
            }
        }
        return $GLOBALS['all_data'][$isbn]["Exemplaires"][$i];
    }

    function get_etat_i_eme_exemplaire($isbn,$i){
        $exemplaire = get_ieme_exemplaire($isbn,$i);
        if($exemplaire !== null){
            return $exemplaire["Etat"];
        }
        return null;
    }
    
    function get_statut_i_eme_exemplaire($isbn,$i){
        $exemplaire = get_ieme_exemplaire($isbn,$i);
        if($exemplaire !== null){
            return $exemplaire["Statut"];
        }
        return null;
    }

    function get_id_etagere_i_eme_exemplaire($isbn,$i){
        $exemplaire = get_ieme_exemplaire($isbn,$i);
        if($exemplaire !== null){
            return $exemplaire["IdEtagere"];
        }
        return null;
    }

    function insert_auteur($auteur_name, $auteur_olid){
        get_conn();
        $result = $GLOBALS['conn_sql']->prepare("CALL spc_insert_Ajout_Auteur(:auteur_name, :auteur_olid)");
        $result->execute([
            ':auteur_name' => $auteur_name,
            ':auteur_olid' => $auteur_olid,
        ]);
        return $result;
    }

    function get_auteur_from_OLID($auteur_OLID){
        // Si le résulte n'est pas déjà stocké -> On fait la requete SQL.
        if(!isset($GLOBALS['all_data']) or !isset($GLOBALS['all_data']['Auteurs']) or !isset($GLOBALS['all_data']['Auteurs'][$auteur_OLID])){
            get_conn();
            $result = $GLOBALS['conn_sql']->prepare("CALL spc_get_auteur_info_from_OLID(:olid_auteur)");
            $result->execute([
                ':olid_auteur' => $auteur_OLID,
                ]);
        }else{
            return $GLOBALS['all_data']['Auteurs'][$auteur_OLID];
        }

        if($result->rowCount() != 0){
            $row = $result->fetch(PDO::FETCH_ASSOC);
            save_auteur_data($row["AuteurName"],$auteur_OLID);
            return $GLOBALS['all_data']['Auteurs'][$auteur_OLID];
        }else{
            return null;
        }
    }

    //Renvoie le nom d'un auteur a partir de son OLID.
    function get_auteur_name_from_OLID($auteur_OLID){
        $auteur = get_auteur_from_OLID($auteur_OLID);
        if($auteur !== null){
            return $auteur;
        }
        return null;
    }



    //Store the data related to auteurs inside the all_data global array.
    function save_auteur_data($auteur_name, $auteur_OLID){
        //Store the data 
        if(! isset($GLOBALS['all_data'])){
            $GLOBALS['all_data'] = [];
        }
        if(! isset($GLOBALS['all_data']['Auteurs'])){
            $GLOBALS['all_data']['Auteurs'] = [];    
        }
        $GLOBALS['all_data']['Auteurs'][$auteur_OLID] = $auteur_name;
    }

    //Renvoie une liste d'auteurs représenté par leur ID dans la DB a partir d'un ISBN
    function get_auteurs_from_isbn($isbn){
        if(isset($GLOBALS['all_data']) and isset($GLOBALS['all_data'][$isbn]) and isset($GLOBALS['all_data'][$isbn]["Auteurs"])){
            return $GLOBALS['all_data'][$isbn]["Auteurs"];
        }
        get_conn();
        $result = $GLOBALS['conn_sql']->prepare("CALL spc_get_auteurs_from_isbn(:isbn)");
        $result->execute([
            ':isbn' => $isbn,
        ]);

        if($result->rowCount() != 0){
            $row = $result->fetch(PDO::FETCH_ASSOC);
            //Store the data 
            if(! isset($GLOBALS['all_data'])){
                $GLOBALS['all_data'] = [];
            }
            if(! isset($GLOBALS['all_data'][$isbn])){
                $GLOBALS['all_data'][$isbn] = [];
            }
            $GLOBALS['all_data'][$isbn]["Auteurs"] = [];
            $n_exemplaire = $result->rowCount();
            for($i=0;$i<$n_exemplaire;$i+=1){
                $GLOBALS['all_data'][$isbn]["Auteurs"][$i] = [];
                
                $GLOBALS['all_data'][$isbn]["Auteurs"][$i] = $row["AuteurOLID"];
                save_auteur_data($row["AuteurName"], $row["AuteurOLID"]);

                if($i + 1 < $n_exemplaire){
                    $row = $result->fetch(PDO::FETCH_ASSOC);
                }
            }
            return $GLOBALS['all_data'][$isbn]["Auteurs"];
        }else{
            return null;
        }
    }

    function insert_auteur_for_isbn($isbn, $auteur_OLID){
        get_conn();
        $result = $GLOBALS['conn_sql']->prepare("CALL spc_insert_Livre_Auteur(:isbn, :auteur_olid)");
        $result->execute([
            ':isbn' => $isbn,
            ':auteur_olid' => $auteur_OLID,
        ]);
        return $result;
    }

    /**
     * Returns an array with key book_exemplaire_id and values their statut.
     */
    function get_exemplaire_statut_from_isbn($isbn){
        get_conn();
        $result = $GLOBALS['conn_sql']->prepare("CALL spc_get_exemplaire_statut_from_isbn(:isbn)");
        $result->execute([
            ':isbn' => $isbn,
        ]);
        if($result->rowCount() != 0){
            $tout_les_exemplaires = [];
            while($row = $result->fetch(PDO::FETCH_ASSOC)){
                $tout_les_exemplaires[$row['IdExemplaire']] = $row['StatutExemplaire'];
            }
            return $tout_les_exemplaires;
        }else{
            return [];
        }
    }

    /**
     * Return true if at least one of the book exemplaire is available.
     */
    function is_disponible_from_isbn($isbn){
        $arr_res = get_exemplaire_statut_from_isbn($isbn);
        
        for($i=0;$i<sizeof($arr_res);$i+=1){
            $statut_exemplaire = $arr_res[array_keys($arr_res)[$i]];
            if($statut_exemplaire == "DISPONIBLE" or $statut_exemplaire == "EN_RANGEMENT"){
                return true;
            }
        }
        return false;
    }
    
    function emprunter_isbn_from_ariseid($isbn, $ariseId){
        get_conn();
        $arr_res = get_exemplaire_statut_from_isbn($isbn);
        for($i=0;$i<sizeof($arr_res);$i+=1){
            $livre_id = array_keys($arr_res)[$i];
            $statut = $arr_res[$livre_id];
            if($statut == "DISPONIBLE" or $statut == "EN_RANGEMENT"){
                break;
            }
        }
        if($statut and ($statut == "DISPONIBLE" or $statut == "EN_RANGEMENT")){
            $insert = $GLOBALS['conn_sql']->prepare("CALL spc_insert_EmpruntExemplaire(:id_exemplaire, :ariseId, :date_debut, :date_fin)");
            try {
                $result = $insert->execute([
                    ':id_exemplaire' => $livre_id,
                    ':ariseId' => $ariseId,
                    ':date_debut' => date("Y-m-d H:i:s", strtotime("+2 hours")),
                    ':date_fin' => date("Y-m-d H:i:s", strtotime("+2 weeks +2 hours")),
                ]);
                return $result;
            }catch (PDOException $e) {
                // Si une erreur SQL survient
                //echo "Erreur SQL : " . $e->getMessage();
                //echo "Erreur SQL : " . $e->getMessage();
                return false;
            }
        }else{
            return false;
        }
        
    }

    //Renvoie vrai si ce livre a un exemplaire déjà emprunté par la personne identifié par son arise_id.
    function get_emprunte_deja_ce_livre_depuis_isbn($isbn,$arise_id){
        if($isbn and $arise_id){
            get_conn();
            $result = $GLOBALS['conn_sql']->prepare("CALL spc_get_current_emprunt_from_isbn(:ariseId, :isbn)");
            $result->execute([
                'ariseId' => $arise_id,
                ':isbn' => $isbn,
            ]);
            if($result->rowCount() != 0){
                return true;
            }else{
                return false;
            }
        }else{
            return false;
        }
    }

    //Renvoie vrai si ce livre est bien rendu, sinon faux.
    function rendre_livre_from_isbn($isbn, $arise_id){
        try {
            get_conn();
            $result = $GLOBALS['conn_sql']->prepare("CALL spc_insert_rendre_livre_from_isbn(:isbn, :ariseId)");
            $result->execute([
                ':ariseId' => $arise_id,
                ':isbn' => $isbn,
            ]);
            return true;
        }catch (PDOException $e) {
            // Si une erreur SQL survient
            //echo "Erreur SQL : " . $e->getMessage();
            return false;
        }
    }

    /**
     * Prend en parametre l'isbn d'un livre, son titre, un auteur, editeur
     * 
     * Renvoie une liste d'editeur qui sont le résultat de la recherche sur OL et qui sont aussi dans notre DB (si $only_inside_db est true)
     */
    function mega_recherche_isbn($isbn, $titre, $auteur, $editeur){
        if(isset($isbn) and get_livre($isbn) !== null){
            return [$isbn];
        }
        try {
            get_conn();
            $insert = $GLOBALS['conn_sql']->prepare("CALL  	spc_get_closest_titre_isbn(:titre, :auteur,:editeur)");
            $insert->execute([
                ':titre' => $titre,
                ':auteur' => $auteur,
                ':editeur' => $editeur
            ]);
            $tout_les_exemplaires = [];
            if($insert->rowCount() != 0){
                while($row = $insert->fetch(PDO::FETCH_ASSOC)){
                    array_push($tout_les_exemplaires, $row['Isbn']);
                }
            }
            return $tout_les_exemplaires;
        }catch (PDOException $e) {
            // Si une erreur SQL survient
            //echo "Erreur SQL : " . $e->getMessage();
            return [];
        }
    }

    /**
     * Prend en paramètre un ARISEID et renvoie une liste d'ISBN qui sont les livres emprunté par cette personne.
     */
    function get_emprunt_from_ariseID($arise_id){
        if(!isset($arise_id) or $arise_id == ""){
            return [];
        }
        try {
            get_conn();
            $insert = $GLOBALS['conn_sql']->prepare("CALL spc_get_emprunt_from_arise_id(:ariseID)");
            $insert->execute([
                ':ariseID' => $arise_id
            ]);
            $tout_les_exemplaires = [];
            if($insert->rowCount() != 0){
                while($row = $insert->fetch(PDO::FETCH_ASSOC)){
                    array_push($tout_les_exemplaires, $row['Isbn']);
                }
            }
            return $tout_les_exemplaires;
        }catch (PDOException $e) {
            // Si une erreur SQL survient
            //echo "Erreur SQL : " . $e->getMessage();
            return [];
        }
    }

    /**
     * Prend en paramètre rien du tout.
     * Renvoie la liste d'ISBN de livre en rangement.
     */
    function get_livre_en_rangement(){
        try {
            get_conn();
            $insert = $GLOBALS['conn_sql']->prepare("CALL spc_get_isbn_en_rangement()");
            $insert->execute([
            ]);
            $tout_les_exemplaires = [];
            if($insert->rowCount() != 0){
                while($row = $insert->fetch(PDO::FETCH_ASSOC)){
                    array_push($tout_les_exemplaires, $row['Isbn']);
                }
            }
            return $tout_les_exemplaires;
        }catch (PDOException $e) {
            // Si une erreur SQL survient
            //echo "Erreur SQL : " . $e->getMessage();
            return [];
        }
    }

    /**
     * Marque le livre comme rendu,
     * Renvoie true si le livre a été bien marqué comme rendu, false sinon.
     */
    function marquer_comme_rendu($isbn){
        try {
            get_conn();
            $insert = $GLOBALS['conn_sql']->prepare("CALL spc_insert_marquer_comme_rendu(:isbn)");
            $insert->execute([
                ':isbn' => $isbn
            ]);
            return true;
        }catch (PDOException $e) {
            // Si une erreur SQL survient
            //echo "Erreur SQL : " . $e->getMessage();
            return false;
        }
    }

    /**
     * Renvoie tout les arise ID dans la DB.
     */
    function get_all_arise_id(){
        try {
            get_conn();
            $insert = $GLOBALS['conn_sql']->prepare("CALL spc_get_all_arise_id()");
            $insert->execute([
            ]);
            $tout_les_id = [];
            if($insert->rowCount() != 0){
                while($row = $insert->fetch(PDO::FETCH_ASSOC)){
                    array_push($tout_les_id, $row['AriseId']);
                }
            }
            return $tout_les_id;
        }catch (PDOException $e) {
            // Si une erreur SQL survient
            //echo "Erreur SQL : " . $e->getMessage();
            return [];
        }
    }

    /**
     * Renvoie tout les ISBN dans la DB
     */
    function get_all_isbn(){
        try {
            get_conn();
            $insert = $GLOBALS['conn_sql']->prepare("CALL spc_get_all_isbn()");
            $insert->execute([
            ]);
            $tout_les_id = [];
            if($insert->rowCount() != 0){
                while($row = $insert->fetch(PDO::FETCH_ASSOC)){
                    array_push($tout_les_id, $row['Isbn']);
                }
            }
            return $tout_les_id;
        }catch (PDOException $e) {
            // Si une erreur SQL survient
            //echo "Erreur SQL : " . $e->getMessage();
            return [];
        }
    }
?> 
