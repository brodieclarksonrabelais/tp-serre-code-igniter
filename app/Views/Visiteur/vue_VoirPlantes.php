<h2><?php echo $TitreDeLaPage ?></h2>
<!--
$TitreDeLaPage : variable récupérée depuis le contrôleur
$lesProduits : variable récupérée depuis le contrôleur (en 'mode tableau associatif')
 -->
<?php foreach ($lesPlantes as $unePlante) :
    echo '<h3>'.anchor('voirlesplantes/'.$unePlante->noplante, $unePlante->nomplante).'</h3>';
endforeach ?>
<p>Pour afficher le détail d'une plante, cliquer sur son libellé</p>