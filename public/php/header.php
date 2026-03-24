
<?php
	//To import Oauth.php
	//error_reporting(E_ALL);
	//ini_set('display_errors', 1);

	require_once 'Oauth.php';
	require_once __DIR__ . '/../config.php';
?>

<head>
	<!-- To include style sheet !-->
    <link rel="stylesheet" href="../css/header.css">

</head>

<header>
	<nav
        class="navbar navbar-expand-lg navbar-dark bg-dark"
      >
        <div class="container-fluid">
          <a class="navbar-brand" href="index.php#small-book-display-box">
            <img src="../image/zyro-image.webp" alt="Logo" width="30" height="40" class="d-inline-block align-text-top">
            Alexandriie
          </a>
          <button
            class="navbar-toggler"
            type="button"
            data-bs-toggle="collapse"
            data-bs-target="#navbarsExample05"
            aria-controls="navbarsExample05"
            aria-expanded="false"
            aria-label="Toggle navigation"
          >
            <span class="navbar-toggler-icon"></span>
          </button>

          <div class="collapse navbar-collapse" id="navbarsExample05">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
              <li class="nav-item">
                <a class="nav-link active" aria-current="page" href="catalogue.php#form-catalogue-centering">
                  Chercher un livre
                </a>
              </li>
              <li class="nav-item">
                <a class="nav-link active" aria-current="page" href="scan_livre.php#affichage-livre-scanned">
                  Scanner un livre
                </a>
              </li>
              <li class="nav-item">
                <a class="nav-link active" aria-current="page" href="emprunts_perso.php#main-content-emprunt">
                  Mes emprunts
                </a>
              </li>
            </ul>

          <div id="connexion-panel" class="Oauth">	
              <?php if ($consumer->is_authenticated()) { ?>
                <span style="  color: var(--bs-navbar-active-color);">Connecté en tant que
                  <strong><?php echo $pseudoAuthenticated; ?></strong>
                  <?php echo $titre_membre; ?>
              </span>

              <form method="POST" action=<?php 
                echo $consumer->get_single_logout_uri("https://alexandriie.iiens.net".$_SERVER['REQUEST_URI']) 
                ?> id="connexion-panel-content">
                
                  <button type="submit" name="logout" value="Se Déconnecter" class="connect-button btn btn-danger">
                      <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-log-out-icon lucide-log-out"><path d="m16 17 5-5-5-5"/><path d="M21 12H9"/><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/></svg>
                      Se déconnecter
                  </button>
              </form>
            <?php } else { ?>
              <form method="post" id="connexion-panel-content">
                  <button type="submit" name="login" value="" class="connect-button btn btn-success">
                      <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-log-in-icon lucide-log-in"><path d="m10 17 5-5-5-5"/><path d="M15 12H3"/><path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4"/></svg>
                      <div>
                          Se Connecter
                      </div>
                  </button>
              </form>

            <?php } ?>
          </div>
          </div>
        </div>
      </nav>
</header>

<!-- 
<script src="../js/header.js" defer></script> -->
</html>