# Alexandriie — Plateforme de Gestion de Bibliothèque Associative

## Présentation
**Alexandriie** est une application web fullstack développée pour l'association de lecture de l'ENSIIE. Le projet vise à moderniser la gestion de la bibliothèque de l'association en proposant un outil de catalogage automatisé et de suivi des emprunts.

Développé selon un cahier des charges rigoureux, le site permet une transition numérique fluide pour les bénévoles de l'association.

## Fonctionnalités Clés
* **Scan de Code-barres (Quagga2)** : Identification instantanée des livres via la caméra du smartphone ou de l'ordinateur.
* **Intégration OpenLibrary API** : Récupération automatique des métadonnées (titre, auteur, couverture) à partir de l'ISBN scanné.
* **Catalogue Dynamique** : Système de recherche multicritères et filtres de disponibilité.
* **Gestion des Emprunts** : Suivi des deadlines et interface d'administration pour marquer les retours de livres.
* **Authentification OAuth** : Connexion sécurisée via le service AriseID de l'école.

## Défis Techniques
L'un des principaux défis a été la gestion du flux vidéo en temps réel pour le décodage des codes-barres en environnement web, ainsi que la synchronisation avec l'API OpenLibrary pour minimiser la saisie manuelle des administrateurs.

## Stack Technique
* **Backend** : PHP 7.4+ (Architecture modulaire).
* **Frontend** : HTML5, JavaScript (Quagga2, npm), CSS3 (Bootstrap 5, SASS).
* **Base de données** : MySQL (Modèle relationnel optimisé).
* **Gestionnaires de paquets** : Composer (PHP) et NPM (JS).

## Installation & Setup

### Dépendances
1. **PHP** : Lancez `composer install` pour récupérer les bibliothèques backend.
2. **JavaScript** : Lancez `npm install` dans le dossier concerné pour installer Quagga2.
3. **CSS** : Si vous modifiez le style, compilez le SASS via :
   sass bootstrap/scss/custom.scss css/bootstrap_compressed.css



# Manuel d'utilisateur pour le site Alexandriie

But du manuel : 

> Le manuel utilisateur assure la prise en main du site par le Client, notamment l’ajout de contenu. Toutes les nouvelles fonctionnalités sont ainsi détaillées et expliquées dans ce manuel qui est fourni sous forme électronique.

## Le site est composé de 4 pages principales 
* La page d'accueil
* Le catalogue
* La page pour scanner un livre
* Les emprunts

## Page d'accueil `index.php`
La page d'accueil contient 3 sections qui peuvent être modifié depuis le fichier php/index.php. Il contient plusieurs sections qui sont généré a partir des fonctions `display_multiple_small_vertical_from_ibsn` qui prennent des isbn en paramètre.

Pour changer les livres affiché sur la page d'accueil, il suffit de changer les isbn dans les fonctions.

## Catalogue `catalogue.php`
Le catalogue est un formulaire qui fait des recherche de livre dans la base de donnée à partir de plusieurs critères de recherche. 

Il peut aussi permettre aux administrateur de voir les livres qui sont en train d'être rangé, ils peuvent ici être marqué comme rendu facilement.

## Page pour scanner un livre `scan_livre.php`
Cette page est construire autour de la librairie Quagga2 qui scanne des code barre et les décode a partir d'un flux vidéo. Il affiche ensuite le livre scanné, si il est dans la bibliothèque.

Pour les administrateurs, cela permet d'ajouter des livres à la bibliothèque facilement. Cette page effectue des requêtes a l'API de OpenLibrary qui permet d'autocompléter l'ajout de nouveau livre à la bibliothèque. Si le livre scanné n'est pas dans la base de donnée d'OpenLibrary, le contenu ne sera pas autocomplété.

Pour ajouter un livre a la bibliothèque, il suffit de scanner le code barre ou rentrer l'isbn directement, puis de vérifier que OpenLibrary a bien auto-complété le contenu des livres et enfin de cliquer sur ajouter le livre a la bibliothèque. Cela va ajouter un exemplaire du livre a la bibliothèque, pour en ajouter d'autre, il suffit d'uniquement rentrer l'isbn du livre à rentrer, l'état du livre et son étagère et un autre exemplaire sera inséré.

## Les emprunts `emprunts_perso.php`
Cette page permet de voir les emprunts personnel a partir de recherche dans la base de données. Un administrateur peut voir les emprunts de n'importe qui.

## Base de donnée SQL
Le site est fondé sur une base de donnée hébergé par ARISE. Tout les emprunts, livres, auteurs et étagères y sont stockés. Toutes les données sont récupéré via l'appel de procédure SQL facilement éditable et visualisable via phpmyadmin. __Lorsque les livre sont ajouté une fois, ils ne sont pas modifiable facilement__, il faut donc aller sur phpmyadmin et les modifier en base.

## Amélioration possible
### Scan de livre
Les livres pourraient être scanné a partir d'une photo en + du flux de caméra si cela est plus pratique.

Des requetes a plusieurs API pourrait être faite pour autocompléter + de livre.

### Style des pages
L'identité visuel du site peut être changé en modifiant les multiples fichiers CSS chacun associé à leur page et fonction.

### Emprunts
Possibilité d'ajout la visualisation des emprunts qui sortent des deadline en ajoutant une procedure SQL a la base de donnée.

### Réservation
Il est peut être possible d'ajouter la possibilité de réserver les livres sur un livre déjà emprunté, mais celà demande quelque changement côté base de donnée.

## Bootstrap & sass
Une partie du css doit être compilé pour éviter que le site demande a télécharger tout bootstrap au premier lancement de celui-ci, cela permet de réduire le point des requetes, le temps de chargement de la page et de sauver des arbres !

Ainsi, le fichier scss contient les instructions pour compiler bootstrap, il faut le compiler localement ou en utilisant l'executable sass dans dev-tool qui permets de compiler un fichier css efficace à charger au lancement du site !

Mettre la commande de compilation ici : 
```
sass bootstrap/scss/custom.scss css/bootstrap_compressed.css
```

Sinon remplacer les lignes au début de head.php pour aller chercher les paquets minimaux. Mais bon globalement ça vaut pas trop le coup donc si vous modifiez le css de bootstrap ou son js, repassez juste sur la source distante.

## Quagga2
Pour installer quagga2, il suffit de lancer `npm install` (dans un tmux pour le perso sinon ça plante) en étant dans le dossier html et il va installer les bon fichiers comme il faut ! 