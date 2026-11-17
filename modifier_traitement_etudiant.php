<?php
    // modifier_traitement_etudiant.php
    require "connexion.php";
 if ($_SERVER["REQUEST_METHOD"]==="POST"){
    $id = $_POST["id"];
    $nouvelleNom = $_POST["nom"];
	$nouvelleMoyenne=$_POST["moyenne"];
	$nouvelleFiliere=$_POST["filiere"];
     $sql = "UPDATE etudiant
            SET nom = '$nouvelleNom',
				filiere = '$nouvelleFiliere',
				moyenne = '$nouvelleMoyenne'
            WHERE id = '$id'";
    if (mysqli_query($connexion, $sql)) {
        echo "etudiant modifie avec succès";
    } else {
        echo "Erreur : " . mysqli_error($connexion);
    }
 }
 ?>
 <form action="modifier_traitement_etudiant.php" method="post">
      <input type="number" name="id" placeholder="Id" required>
 <input type="text" name="nom" placeholder="nom" required>
  <input type="text" name="filiere" placeholder="Filiere" required>
 <input type="number" name="moyenne" placeholder="moyenne" required>
  
    <button type="submit">Modifier</button>
</form>

