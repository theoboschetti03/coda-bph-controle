<?php

require_once 'inc/page.inc.php';


$page = new HTMLPage('Le jeu des allumettes');
$nb_allumettes = 21;
$take_allumettes = 0;
$remaining_allumettes = &$nb_allumettes;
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


$jouées = jouer($length);


$html = <<< HTML
<form>
    <select name ="longueur">
        $jouées
    </select>
</form>
HTML;

for ($i = 1; $i <= $nb_allumettes; $i++){
    echo(" | ");
    
}
echo("nombre d allumettes : " . $nb_allumettes);
echo $html;
echo $page->render();
