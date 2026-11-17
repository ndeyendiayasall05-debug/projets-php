<?php
    // ajout_traitement_matieres.php
    require "connexion.php";
 
    $id = $_POST["id"];
    $nom = $_POST["nom"];
    $coef = $_POST["coef"];
 
    $sql = "INSERT INTO matieres (id, nom, coef)
            VALUES ('$id', '$nom', '$coef')";
    if (mysqli_query($connexion, $sql)) {
        echo "matieres ajouté avec succès (id " . mysqli_insert_id($connexion) . ")";
    } else {
        echo "Erreur : " . mysqli_error($connexion);
    }
?>
<!-- insertion.php -->
<form action="ajout_traitement_matieres.php" method="post">
    <input type="number" name="id" placeholder="Id" required>
    <input type="text" name="nom" placeholder="nom" required>
    <input type="number" name="coef" placeholder="Coef">
    <button type="submit">Ajouter</button>
	
</form>