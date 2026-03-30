<br><br><br>
<?php
if ($planteAjoute) { // true (1) si ajout, false (0) sinon
    echo 'Ajout de la plante effectué.';
} else {
    echo "Echec de l'ajout plante.";
}
?>
<br><br><br>
<p><a href="<?php echo site_url('voirlesplantes') ?>">Retour à la liste des Plantes</a></p>