<?php
    // ajout_traitement_enseignant.php
    require "connexion.php";
 
    $ide = $_POST["ide"];
    $nom = $_POST["nom"];
    $prenom = $_POST["prenom"];
	$dicipline= $_POST["dicipline"];
 
    $sql = "INSERT INTO enseignant (ide, nom, prenom,dicipline)
            VALUES ('$ide', '$nom', '$prenom','$dicipline')";
    if (mysqli_query($connexion, $sql)) {
        echo "enseignant ajouté avec succès (ide " . mysqli_insert_id($connexion) . ")";
    } else {
        echo "Erreur : " . mysqli_error($connexion);
    }
?>
<!-- insertion.php -->
<form action="ajout_traitement_enseignant.php" method="post">
    <input type="number" name="ide" placeholder="Ide" required>
    <input type="text" name="nom" placeholder="nom" required>
    <input type="text" name="prenom" placeholder="prenom">
	 <input type="text" name="dicipline" placeholder="dicipline" required>
    <button type="submit">Ajouter</button>
	
</form>