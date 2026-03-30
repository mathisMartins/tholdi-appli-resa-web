<?php
include_once '_debut.inc.php';
$codeUtilisateur = $_SESSION["utilisateur"]["codeUtilisateur"];

if (isset($_POST)){
    
    $adresse = $_SESSION["utilisateur"]["adresse"] = $_POST["adresse"];
    $ville = $_SESSION["utilisateur"]["ville"] =$_POST["ville"];
    $cp = $_SESSION["utilisateur"]["cp"] =$_POST["cp"];
    $codePays = $_SESSION["utilisateur"]["codePays"] =$_POST["codePays"];
}



?>

<div>
    <br>
    nom : <?php echo $_SESSION["utilisateur"]["raisonSociale"]?>
    <br>
    <br>
    <form action="consultationInformationsPersonelle.php" method ="post">
        adresse : <input type="text" name="adresse" id="adresse" value="<?php echo $_SESSION["utilisateur"]["adresse"]; ?>">
        ville : <input type="text" name="ville" id="ville" value="<?php echo $_SESSION["utilisateur"]["ville"]; ?>">
        cp : <input type="text" name="cp" id="cp" value="<?php echo $_SESSION["utilisateur"]["cp"]; ?>">
        <select name ="codePays" id="codePays">
            <?php
            $collectionDePays = listePays();
            foreach ($collectionDePays as $unPays):
                ?>
                <option value="<?php echo $unPays["codePays"];?>">
                    <?php echo $unPays["nomPays"]?>
                </option>
                <?php
            endforeach;
            ?>
        </select>
        <input type="submit" value="Valider">
</div>

<?php
include_once '_fin.inc.php';