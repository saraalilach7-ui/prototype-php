<?php
$nom = $_POST['nom'];
$prenom = $_POST['prenom'];
$adresse = $_POST['adresse'];
$ville = $_POST['ville']; 
$cp = $_POST['cp'];
?>

<!DOCTYPE html>
<html>
<body>

<h2>Informations du client :</h2>

<table border="3">
    <tr><th>Champ</th><th>Valeur</th></tr>
    <tr><td>Nom</td><td><?php echo $nom; ?></td></tr>
    <tr><td>Prénom</td><td><?php echo $prenom; ?></td></tr>
    <tr><td>Adresse</td><td><?php echo $adresse; ?></td></tr>
    <tr><td>Ville</td><td><?php echo $ville; ?></td></tr>
    <tr><td>Code postal</td><td><?php echo $cp; ?></td></tr>
</table>

</body>
</html>
