<?php
namespace App\Controllers;
use App\Models\ModelePlante;
use App\Models\ModeleUtilisateur;

helper(['url', 'assets', 'form']);
 
class Administrateur extends BaseController
{
    public function ajouterPlante()
    {
        $data['TitreDeLaPage'] = 'Ajouter une Plante';
        if (!$this->request->is('post')) {
            return view('Templates/Header')
            . view('Administrateur/vue_AjouterPlante', $data)
            . view('Templates/Footer');
        }
        $reglesValidation = [
            'txtNoPlante' => 'required|integer',
            'txtNomPlante' => 'required|string|max_length[30]',
            'txtNoRegion' => 'required|integer',
        ];
        if (!$this->validate($reglesValidation)) {

            $data['TitreDeLaPage'] = "Saisie plante incorrecte";
            return view('Templates/Header')
            . view('Administrateur/vue_AjouterPlante', $data)
            . view('Templates/Footer');
        }

        $donneesAInserer = array(
            'noplante' => $this->request->getPost('txtNoPlante'),
            'nomplante' => $this->request->getPost('txtNomPlante'),
            'noregion' => $this->request->getPost('txtNoRegion'),
        ); 
        $modPlante = new ModelePlante();
        $donnees['planteAjoute'] = $modPlante->insert($donneesAInserer, false);

        return view('Templates/Header')
            .view('Administrateur/vue_RapportAjouterPlante', $donnees)
            .view('Templates/Footer');
    } 

}