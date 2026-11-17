<?php
    // modifier_traitement_enseignant.php
    require "connexion.php";
 if ($_SERVER["REQUEST_METHOD"]==="POST"){
    $ide = $_POST["ide"];
    $nouvelleNom = $_POST["nom"];
	$nouvellePrenom=$_POST["prenom"];
	$nouvelleDicipline=$_POST["dicipline"];
     $sql = "UPDATE enseignant
            SET nom = '$nouvelleNom',
				prenom = '$nouvellePrenom',
				dicipline = '$nouvelleDicipline'
            WHERE ide = '$ide'";
    if (mysqli_query($connexion, $sql)) {
        echo "enseignant modifie avec succès";
    } else {
        echo "Erreur : " . mysqli_error($connexion);
    }
 }
 ?>
 <form action="modifier_traitement_enseignant.php" method="post">
      <input type="number" name="ide" placeholder="Ide" required>
 <input type="text" name="nom" placeholder="nom" required>
  <input type="text" name="prenom" placeholder="prenom" required>
 <input type="text" name="dicipline" placeholder="dicipline" required>
  
    <button type="submit">Modifier</button>
</form>

