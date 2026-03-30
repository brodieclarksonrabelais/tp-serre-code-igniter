<?php
 
echo '<h2>'.$TitreDeLaPage.'</h2>';
 
echo '<table>';
 
echo '<tr><td>Numero de plante :</td><td>'.$unePlante->noPlante.'</td></tr>';
echo '<tr><td>Nom :</td><td>'.$unePlante->nomPlante.'</td></tr>';
echo '<tr><td>No region :</td><td>'.$unePlante->noRegion.'</td></tr>';
echo '</table>';
echo '<p>'.anchor('voirlesplantes','Retour à la liste de toutes les Plantes').'</p>';