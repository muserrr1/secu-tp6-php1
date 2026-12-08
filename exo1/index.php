<?php
// debut d un script php melange au html (vu dans le slide 58)

// tableau associatif : cle = nom, valeur = moyenne (vu dans le slide 64)
$etudiantsNote = [
    "JOHN"   => 9,
    "BOB"    => 15.5,
    "RAYANE" => 7,
    "ROSIE"  => 13
];

// fonction avec parametre et retour (vu dans le slide 71)
// operateur de comparaison >= (vu dans le slide 66)
function estAdmissible($note) {
    return $note >= 10;
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Etudiants-Note</title>
</head>
<body>
    <table id="table1" border="1">
        <tr>
            <th>Etudiant</th>
            <th>Note</th>
        </tr>
        <?php
        // boucle foreach sur un tableau associatif (vu dans le slide 69)
        foreach ($etudiantsNote as $nom => $note) {
            // appel de la fonction et condition if / else (vu dans le slide 67)
            if (estAdmissible($note)) {
                $couleur = "rgb(136,248,136)";
            } else {
                $couleur = "rgb(251,173,173)";
            }
        ?>
        <!-- affichage avec echo (vu dans le slide 61) -->
        <tr class="row">
            <td class="etud"><?php echo $nom; ?></td>
            <td class="note" style="background-color: <?php echo $couleur; ?>;"><?php echo $note; ?></td>
        </tr>
        <?php } ?>
    </table>
</body>
</html>