<?php
// debut d un script php melange au html (vu dans le slide 58)

// tableau associatif de tableaux associatifs (vu dans le slide 64)
// status : "1" = online, "0" = offline
$serveurs = [
    "api-01"   => ["cpu" => 45, "ram" => 60, "status" => "1"],
    "api-02"   => ["cpu" => 92, "ram" => 78, "status" => "1"],
    "db-prod"  => ["cpu" => 70, "ram" => 95, "status" => "1"],
    "web-01"   => ["cpu" => 30, "ram" => 40, "status" => "1"],
    "web-02"   => ["cpu" => 55, "ram" => 65, "status" => "0"],
    "cache-01" => ["cpu" => 88, "ram" => 92, "status" => "1"]
];

// variables du resume (types primitifs, vu dans le slide 60)
$totalOnline   = 0;
$sommeScores   = 0;
$meilleurNom   = "";
$meilleurScore = -1;
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Monitoring de serveurs</title>
</head>
<body>
    <table id="table1" border="1">
        <tr>
            <th>Serveur</th>
            <th>CPU%</th>
            <th>RAM%</th>
            <th>Status</th>
            <th>Score</th>
            <th>État</th>
        </tr>
        <?php
        // boucle foreach sur un tableau associatif (vu dans le slide 69)
        foreach ($serveurs as $nom => $infos) {
            // acces aux cases d un tableau associatif (vu dans le slide 64)
            $cpu = $infos["cpu"];
            $ram = $infos["ram"];

            // calcul du score avec les operateurs arithmetiques (vu dans le slide 66)
            $score = 100 - ($cpu + $ram) / 2;

            // operateurs de comparaison et logique ou (vu dans le slide 66)
            $critique = ($cpu > 85 || $ram > 90);

            // condition if / else (vu dans le slide 67)
            if ($infos["status"] == "1") {
                $statusTexte = "online";
                $totalOnline++; // incrementation de 1 (vu dans le slide 66)
            } else {
                $statusTexte = "offline";
            }

            // condition if / elseif / else pour letat (vu dans le slide 67)
            if ($critique) {
                $etat = "CRITIQUE";
            } elseif ($score >= 50) {
                $etat = "OK";
            } else {
                $etat = "ATTENTION";
            }

            // couleur de la ligne : offline > critique > score >= 50 > sinon (vu dans le slide 67)
            if ($infos["status"] == "0") {
                $couleur = "rgb(200,200,200)";
            } elseif ($critique) {
                $couleur = "rgb(255,180,180)";
            } elseif ($score >= 50) {
                $couleur = "rgb(180,255,180)";
            } else {
                $couleur = "rgb(255,220,150)";
            }

            // cumul pour le resume (operateur +=, vu dans le slide 66)
            $sommeScores += $score;
            if ($score > $meilleurScore) {
                $meilleurScore = $score;
                $meilleurNom   = $nom;
            }
        ?>
        <!-- affichage des variables avec echo (vu dans le slide 61) -->
        <tr class="row" style="background-color: <?php echo $couleur; ?>;">
            <td class="serveur"><?php echo $nom; ?></td>
            <td class="cpu"><?php echo $cpu; ?></td>
            <td class="ram"><?php echo $ram; ?></td>
            <td class="status"><?php echo $statusTexte; ?></td>
            <td class="score"><?php echo $score; ?></td>
            <td class="etat"><?php echo $etat; ?></td>
        </tr>
        <?php } ?>
    </table>

    <?php
    // count() donne le nombre de cases d un tableau (vu dans le slide 65)
    // les variables globales sont accessibles ici (vu dans le slide 75)
    $moyenne = $sommeScores / count($serveurs);
    ?>
    <h3>Résumé</h3>
    <!-- concatenation avec le point (vu dans le slide 60) -->
    <p>Serveurs online: <span id="total_online_servers"><?php echo $totalOnline; ?></span></p>
    <p>Score moyen: <span id="moy_scores"><?php echo $moyenne; ?></span></p>
    <p>Meilleur serveur: <span id="best_serv"><?php echo $meilleurNom . " (" . $meilleurScore . ")"; ?></span></p>
</body>
</html>