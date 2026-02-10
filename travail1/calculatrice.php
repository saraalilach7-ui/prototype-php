<!DOCTYPE html>
<html>
<body>
    
<h2>Calculatrice</h2>

<form method="post">

Nombre 1:
<input type="text" name="n1"><br><br>

Nombre 2:
<input type="text" name="n2"><br><br>

Opération:
<select name="op">
<option value="+">+</option>
<option value="-">-</option>
<option value="*">*</option>
<option value="/">/</option>
</select>

<br><br>

<input type="submit" name="calculer" value="Calculer">

</form>

<?php

// functions
function addition($a, $b) {
    return $a + $b;
}
            
function soustraction($a, $b) {
    return $a - $b;
}

function multiplication($a, $b) {
    return $a * $b;
}

function division($a, $b) {
    return $a / $b;
}

// traitement
if (isset($_POST["calculer"])) {

    $n1 = $_POST["n1"];
    $n2 = $_POST["n2"];
    $op = $_POST["op"];

    // validation
    if ($n1 == "" || $n2 == "") {
        echo "<p style='color:red'>Remplissez tous les champs</p>";
    }
    elseif ($op == "/" && $n2 == 0) {
        echo "<p style='color:red'>Division par zéro impossible</p>";
    }
    else {

        switch ($op) {
            case "+":
                $resultat = addition($n1, $n2);
                $type = "Addition";
                break;
                
            case "-":
                $resultat = soustraction($n1, $n2);
                $type = "Soustraction";
                break;

            case "*":
                $resultat = multiplication($n1, $n2);
                $type = "Multiplication";
                break;

            case "/":
                $resultat = division($n1, $n2);
                $type = "Division";
                break;
        }

        echo "<h3>Résultat ($type) : $resultat</h3>";
    }
}

?>

</body>
</html>
