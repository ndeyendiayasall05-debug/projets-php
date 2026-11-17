<?php
    // modifier_traitement_matieres.php
    require "connexion.php";
 if ($_SERVER["REQUEST_METHOD"]==="POST"){
    $id = $_POST["id"];
    $nouvelleNom = $_POST["nom"];
	$nouvelleCoef=$_POST["coef"];
     $sql = "UPDATE matieres
            SET nom = '$nouvelleNom',
				coef = '$nouvelleCoef'
            WHERE id = '$id'";
    if (mysqli_query($connexion, $sql)) {
        echo "matiere modifie avec succès";
    } else {
        echo "Erreur : " . mysqli_error($connexion);
    }
 }
 ?>
 <form action="modifier_traitement_matieres.php" method="post">
      <input type="number" name="id" placeholder="Id" required>
 <input type="text" name="nom" placeholder="nom" required>
  <input type="number" name="coef" placeholder="Coef" required>
  
    <button type="submit">Modifier</button>
</form>
