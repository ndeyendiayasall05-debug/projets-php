<?php
    // ajout_traitement_etudiant.php
    require "connexion.php";
 
    $id = $_POST["id"];
    $nom = $_POST["nom"];
    $filiere = $_POST["filiere"];
	$moyenne= $_POST["moyenne"];
 
    $sql = "INSERT INTO etudiant (id, nom, filiere,moyenne)
            VALUES ('$id', '$nom', '$filiere','$moyenne')";
    if (mysqli_query($connexion, $sql)) {
        echo "utilisateur ajouté avec succès (id " . mysqli_insert_id($connexion) . ")";
    } else {
        echo "Erreur : " . mysqli_error($connexion);
    }
?>
<!-- insertion.php -->
<form action="ajout_traitement_etudiant.php" method="post">
    <input type="number" name="id" placeholder="Id" required>
    <input type="text" name="nom" placeholder="nom" required>
    <input type="text" name="filiere" placeholder="filiere">
	 <input type="number" name="moyenne" placeholder="moyenne" required>
    <button type="submit">Ajouter</button>
	
</form>