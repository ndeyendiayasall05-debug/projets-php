<?php
    // Supprimer_traitement_enseignant.php
    require "connexion.php";
	if(isset($_POST["ide"])){
 
    $ide = $_POST["ide"];
 
    $sql = "DELETE FROM enseignant
			WHERE ide = '$ide'";
 
    if (mysqli_query($connexion, $sql)) {
		if (mysqli_affected_rows($connexion)>0){
		echo"enseignantss supprimer avec succes";}
		else{
		echo"Aucun enseignant n a cette ide";}}
     else {
	echo "Erreur : " . mysqli_error($connexion);}
    }
?>
<!-- Supprimer.php -->
<form action="Supprimer_traitement_enseignant.php" method="post">
<input type="number" name="ide" placeholder="ide" required>
    
    <button type="submit">Supprimer</button>
</form>
