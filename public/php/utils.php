<?php

    use GuzzleHttp\RetryMiddleware;

    require_once __DIR__ . "/Oauth.php";
    require_once __DIR__ . "/sql_wraper.php";

    $is_connected = $consumer->is_authenticated();
    function get_base_url(){
        return "https://alexandriie.iiens.net";
    }

    function get_small_cover_url($isbn){
        return get_base_url() . "/couvertures/small/" . $isbn .".jpg";
    }

    function get_medium_cover_url($isbn){
        return get_base_url() . "/couvertures/medium/" . $isbn .".jpg";
    }

    function get_large_cover_url($isbn){
        return get_base_url() . "/couvertures/large/" . $isbn .".jpg";
    }

    function get_all_id_etagere($isbn){
        $n_livre = get_nombre_exemplaire($isbn);
        $id_deja_trouve = [];
        for($i=0;$i<$n_livre;$i+=1){
            $id_actuel = get_id_etagere_i_eme_exemplaire($isbn,$i);
            if(isset($id_actuel)){
                $deja_trouve = false;
                for($j=0;$j<sizeof($id_deja_trouve);$j+=1){
                    if($id_deja_trouve[$j] == $id_actuel){
                        $deja_trouve = true;
                    }
                }
                if(!$deja_trouve){
                    array_push($id_deja_trouve,$id_actuel);
                }
            }
        }
        return $id_deja_trouve;
    }

    /**
     * Convert an array of auteurs into HTML elements.
     */
    function get_div_all_auteur($auteur_array, $isbn){
        if($auteur_array == null){
            $n_auteur = 0;
        }else{
            $n_auteur = sizeof($auteur_array);
        }
        ?>
        <div id="big-display-nombre-auteur<?php echo("-".$isbn) ?>"><?php echo($n_auteur)?></div>
        <?php   
        for($i=0;$i<$n_auteur;$i+=1){
            ?>
            <div id="big-display-auteur<?php echo("-".$isbn ."-".$i);?>"><?php echo(get_auteur_from_OLID($auteur_array[$i]));?></div>
            <?php
        }
        ?>
        <?php
    }

    /**
     * Convert an array of etageres into HTML elements.
     */
    function get_div_all_etagere($etagere_array, $isbn){
        if($etagere_array == null){
            $n_auteur = 0;
        }else{
            $n_auteur = sizeof($etagere_array);
        }
        ?>
        <div id="big-display-nombre-etagere<?php echo("-".$isbn) ?>"><?php echo($n_auteur)?></div>
        <?php   
        for($i=0;$i<$n_auteur;$i+=1){
            ?>
            <div id="big-display-etagere<?php echo("-".$isbn ."-".$i);?>"><?php echo($etagere_array[$i]);?></div>
            <?php
        }
        ?>
        <?php
    }

    /**
     * Renvoie le statut du livre mis en paramètre.
     * DISPONIBLE
     * INDISPONIBLE
     * DEJA_RESERVE
     * DEJA_EMPRUNTE
     */
    function get_statut_livre_from_isbn($isbn){
        $all_statut = get_exemplaire_statut_from_isbn($isbn);
        $n_statut = sizeof($all_statut);
        $is_emprunte = false;
        $is_disponible = false;
        $is_reserve = false;
        $is_en_rangement = false;
        for($i=0;$i<$n_statut;$i+=1){
            $statut = $all_statut[array_keys($all_statut)[$i]];
            if($statut == "DISPONIBLE"){
                $is_disponible = true;
            }
            if($statut == "RESERVE"){
                $is_reserve = true;
            }
            if($statut == "EMPRUNTE"){
                $is_emprunte = true;
            }
            if($statut == "EN_RANGEMENT"){
                $is_en_rangement = true;
            }
        }

        if(! $GLOBALS["is_connected"]){
            if($is_disponible or $is_en_rangement){
                return "DISPONIBLE";
            }else{
                return "INDISPONIBLE";
            }
        }else{
            // Besoin de savoir si le livre est emprunté par soi
            if($is_emprunte and is_emprunte_par_soi($isbn)){
                return "DEJA_EMPRUNTE";
            }elseif($is_reserve and is_reserve_par_soi($isbn)){
                return "DEJA_RESERVE";
            }elseif($is_disponible or $is_en_rangement){
                return "DISPONIBLE";
            }else{
                return "INDISPONIBLE";
            }
        }
    }

    // Renvoie vrai si un des exemplaire est déjà emprunté par soi et faux sinon
    function is_emprunte_par_soi($isbn){
        if($GLOBALS["identifiant"]){
            return get_emprunte_deja_ce_livre_depuis_isbn($isbn,$GLOBALS["identifiant"]);
        }else{
            return false;
        }
    }

    // Renvoie vrai si un des exemplaires est déjà réservé par soi et faux sinon
    function is_reserve_par_soi($isbn){
        // Obtenir la réservation qui est en cours (celle dont la date d'aujourd'hui est entre le début de l'emprunt et la fin)
        // Si cette réservation est réalisé par soi, alors c'est que l'on a réservé le livre.
        return false;
        
    }
?>