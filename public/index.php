<!DOCTYPE html>
<?php
$title = "Alexandriie";                   
require_once "head.php";                 
?>
<html>

<body>

<?php
require_once "header.php";
?>


<?php
require_once "book_display.php";
?>

<div>

<link rel="stylesheet" href="../css/index.css">

<?php 

display_multiple_small_vertical_from_ibsn("Nos coups de coeurs", ["0871705907","0919841082","2841728994"]);

?>

<div class="d-flex justify-content-center align-items-center">
    <?php display_book_horizontal_from_ibsn((9780140328721)); ?>
</div>

<?php

display_multiple_small_vertical_from_ibsn("Nos recommandations", ["9780140328721","9781580495752","9782340038158","9780140328721","9781580495752"]);

?>

</div>
<?php
include "footer.php";                
?>

</body>
</html>