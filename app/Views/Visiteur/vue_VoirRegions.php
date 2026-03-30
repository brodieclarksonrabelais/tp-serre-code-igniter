<h2><?php echo $TitreDeLaPage ?></h2>
<?php foreach ($lesRegions as $uneRegion) :
    echo '<h3>'.anchor('voirlesregions/'.$uneRegion->noregion, $uneRegion->nomregion).'</h3>';
endforeach ?>
<p>Pour afficher le détail d'une region, cliquer sur son libellé</p>