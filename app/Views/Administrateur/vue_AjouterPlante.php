<h2><?php echo $TitreDeLaPage ?></h2>
<?php
if ($TitreDeLaPage == 'Saisie plante incorrecte')
  echo service('validation')->listErrors(); 
 
echo form_open('ajouterplante') 
?>
 
<?php echo csrf_field(); ?>

<label for="txtNoPlante">Numéro de plante :</label>
<input type="input" name="txtNoPlante" value="<?php echo set_value('txtNoPlante'); ?>" /><br />
 
<label for="txtNomPlante">Nom de la plante :</label>
<input type="input" name="txtNomPlante" value="<?php echo set_value('txtNomPlante'); ?>" /><br />
 
<label for="txtNoRegion">Numéro de région : </label>
<input type="input" name="txtNoRegion" value="<?php echo set_value('txtNoRegion'); ?>" /><br />
 
<input type="submit" name="submit" value="Ajouter une plante" />
<?php echo form_close(); ?>