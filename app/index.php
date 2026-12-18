<?php

require_once 'inc/page.inc.php';


$page = new HTMLPage('Le jeu des allumettes');
$nb_allumettes = 21;
$take_allumettes = 0;
$length = 3;

function jouer(int $nb_jouées): string{
    $nb_jouées = "";

    for($i = 1; $i < 4; $i++){
        if ($i === $nb_jouées){
            $nb_jouées .= "<option value=\"$i\" selected>$i</option>";
        } else
          $nb_jouées .= "<option value=\"$i\">$i</option>";
    }
    return $nb_jouées;
}
if($_SERVER["REQUEST_METHOD"] === "POST"){
    $length = (int) htmlspecialchars ($_POST["longueur"] ?? "");

}

function remain_allumettes(int $take_allumettes, int $nb_allumettes, int $length): int{
    if ($length < 1 || $length > 3){
        $take_allumettes = "";
        $nb_allumettes = $nb_allumettes;
    
    } else if ($length === 1){
        $take_allumettes++;
        $nb_allumettes--;

    } else if ($length === 2){
        $take_allumettes+=2;
        $nb_allumettes-=2;
    } else if ($length === 3){
        $take_allumettes +=3;
        $nb_allumettes -=3;
    }

    return $nb_allumettes;
}

$jouées = jouer($length);


$html = <<< HTML
<form metho ="POST" action ="/">
    <select name ="longueur">
        $jouées
    </select>
    $nb_allumettes
</form>
HTML;

for ($i = 1; $i <= $nb_allumettes; $i++){
    echo(" | ");
    
}
echo("nombre d allumettes : " . $nb_allumettes);
echo $html;
echo $page->render();
