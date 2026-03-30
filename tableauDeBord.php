<?php
include_once '_debut.inc.php';
$codeUtilisateur = $_SESSION["utilisateur"]["codeUtilisateur"];

$nbReservation = obtenirNombreDeReservation($codeUtilisateur);
$nbReservationEnCours = obtenirNombreDeReservationEnCours($codeUtilisateur);
$nbReservationValidées = obtenirNombreDeReservationValidées($codeUtilisateur);
?>
<div>
    <br>
    Nombre total de réservation :  <?php echo $nbReservation["nbReservation"] ;?> 
    <br>
    <br>
    Nombre total de réservation en cours :  <?php echo $nbReservationEnCours["nbReservationEnCours"] ;?> 
    <br>
    <br>
    Nombre total de réservation validées :  <?php echo $nbReservationValidées["nbReservationValidées"] ;?> 
</div>

<?php
include_once '_fin.inc.php';

