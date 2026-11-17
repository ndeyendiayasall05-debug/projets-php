<?php
    // supprimer_traitement_etudiant.php
    require "connexion.php";
	if(isset($_POST["id"])){
 
    $id = $_POST["id"];
 
    $sql = "DELETE FROM etudiant
			WHERE id = '$id'";
 
    if (mysqli_query($connexion, $sql)) {
		if (mysqli_affected_rows($connexion)>0){
		echo"etudiant supprimer avec succes";}
		else{
		echo"Aucun etudiant n a cette id";}}
     else {
	echo "Erreur : " . mysqli_error($connexion);}
    }
?>
<!-- Supprimer.php -->
<form action="Supprimer_traitement_etudiant.php" method="post">
<input type="number" name="id" placeholder="id" required>
    
    <button type="submit">Supprimer</button>
</form>
