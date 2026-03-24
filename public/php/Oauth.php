<?php
require_once("/usr/share/php/ariseid/client/OAuthAriseClient.php");
//require_once("./credentials.php");

//Codes BDD en dur à éviter ! Utiliser le fichier config.php créé sur le serveur (et hors du repertoire git, ou git ignoré bien sur)

//fichiers de config
require_once __DIR__ . '/../config.php';      // ← vers html/config.php
//require_once __DIR__ . '/credentials.php';


try {
    // Connexion à MySQL avec PDO
    $conn = new PDO("mysql:host=$host;dbname=$database", $user, $password);
    // Configurer PDO pour lancer des exceptions en cas d'erreur
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    //echo "<script>console.log('database connected');</script>";
} catch (PDOException $e) {
    // En cas d'erreur, afficher un message et arrêter le script
    echo "Connection failed: " . $e->getMessage();
}

$consumer = OAuthAriseClient::getInstance($consumer_key, $consumer_secret, $consumer_private_key);

if (isset($_POST['login'])) {
        $consumer->authenticate();
}

if ($consumer->has_just_authenticated()) {
        session_regenerate_id();
        $consumer->session_id_changed();
}

if($consumer->is_authenticated()){
    ?>
    <script>
        isAuthenticated=true;
    </script>
    <?php
}else{
    ?>
    <script>
        isAuthenticated=false;
    </script>
    <?php
}


$is_owner = false;
$is_admin = false;
$is_member = false;
$titre_membre = "";
if ($consumer->is_authenticated()) {
    $results = $consumer->api()->begin()
        ->get_identifiant()
        ->get_nom()
        ->get_prenom()
        ->get_surnom()
        ->get_promotion()
        ->get_assoce_member()
        ->get_assoce_master()
        ->get_assoce_owner()
        ->done();
    /** @var ARISE_ID */
    $identifiant = $results[0]();
    $nom = $results[1]();
    $prenom = $results[2]();
    $pseudo = $results[3]();
    $promo = $results[4]();
    $assoce_member = $results[5]();
    $assoce_master = $results[6]();
    $assoce_owner = $results[7]();

    // Vérifie si le joueur existe déjà dans la table via identifiant et prénom
    $stmt = $conn->prepare("SELECT * FROM Etudiant WHERE AriseId = :identifiant");
    $stmt->execute([
        ':identifiant' => $identifiant
    ]);
    $annee_courante = date("Y");
    if ($stmt->rowCount() == 0) {
        // Si pas trouvé, on l'insère
        $insert = $conn->prepare("CALL spc_insert_Etudiant(:nom, :prenom, :promo, :pseudo, :identifiant)");
        $insert->execute([
            ':nom' => $nom,
            ':prenom' => $prenom,
            ':promo' => $promo-$annee_courante-1,
            ':pseudo' => $pseudo,
            ':identifiant' => $identifiant
        ]);

        //echo "<script>console.log('Nouvel étudiant ajouté : $prenom $nom');</script>";
    } else {
        //echo "<script>console.log('Étudiant déjà existant : $prenom $nom');</script>";
    }

    //possible de faire des requêtes ici aussi pour manipuler la table "Étudiant" notamment

    //Mise jour si l'étudiant est membre, admin ou owner de bdsf

    
    try {
            for($i=0;$i<sizeof($assoce_member);$i+=1){
                $assoce_name = $assoce_member[array_keys($assoce_member)[$i]];
                if(strcmp($assoce_name, "bdsf") == 0){
                    $is_member = true;
                }
            }
    }
    catch(OAuthAPIException $e) {
            echo "Erreur : ".$e->getMessage();
    }
    
    try {
            for($i=0;$i<sizeof($assoce_master);$i+=1){
                $assoce_name = $assoce_master[array_keys($assoce_master)[$i]];
                if(strcmp($assoce_name, "bdsf") == 0){
                    $is_admin = true;
                    $is_member = true;
                }
            }
    }
    catch(OAuthAPIException $e) {
            echo "Erreur : ".$e->getMessage();
    }

    try {
            for($i=0;$i<sizeof($assoce_owner);$i+=1){
                $assoce_name = $assoce_owner[array_keys($assoce_owner)[$i]];
                if(strcmp($assoce_name, "bdsf") == 0){
                    $is_owner = true;
                    $is_admin = true;
                    $is_member = true;
                }
            }
    }
    catch(OAuthAPIException $e) {
            echo "Erreur : ".$e->getMessage();
    }
    $pseudoAuthenticated = "";
    if($pseudo != ""){
        $pseudoAuthenticated = $pseudo;
    }else{
        $pseudoAuthenticated = $prenom;
    }

    $titre_membre = "";
    if($is_owner){
        $titre_membre = "(Président)";
    }elseif($is_admin){
        $titre_membre = "(Administrateur)";
    }elseif($is_member){
        $titre_membre = "(Membre)";
    }
}
?>
