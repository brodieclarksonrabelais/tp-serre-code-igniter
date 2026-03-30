<?php
 
echo '<h2>'.$TitreDeLaPage.'</h2>';
 
echo '<table>';
 
echo '<tr><td>Numéro region : </td><td>'.$uneRegion->noregion.'</td></tr>';
echo '<tr><td>Nom : </td><td>'.$uneRegion->nomregion.'</td></tr>';

/*foreach ($lesPlantes as $unePlante) :
    echo '<tr><td>'.anchor('voirplantesparregion/'.$unePlante->noplante, $unePlante->nomplante).'</td></tr>';
endforeach;*/

echo '</table>';
echo '<p>'.anchor('voirlesplantes','Retour à la liste de toutes les Plantes').'</p>';