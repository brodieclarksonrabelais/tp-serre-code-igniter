<?php
namespace App\Controllers;
use App\Models\ModelePlante;
use App\Models\ModeleRegion;
use App\Models\ModeleUtilisateur;
helper(['assets']);

class Visiteur extends BaseController
{
    public function voirLesPlantes($noPlante = null)
    {
        $modPlante = new ModelePlante(); //instanciation du modèle
        if ($noPlante === null)
        {
            $donnees['lesPlantes'] = $modPlante->findAll();
            $donnees['TitreDeLaPage'] = "Liste les plantes";
            return view('Templates/Header')
            . view('Visiteur/vue_VoirPlantes', $donnees)
            . view('Templates/Footer');
        }else{
            $data['unePlante'] = $modPlante->find($noPlante);
 
            if (empty($data['unePlante'])) {
                throw\CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
            }
            $data['TitreDeLaPage'] = $data['unePlante']->nomplante;
 
            return view('Templates/Header')
            . view('Visiteur/vue_VoirDetailUnePlante', $data)
            . view('Templates/Footer');
        }
    }

    public function seConnecter()
    {
        helper(['form']);
        $session = session();
 
        $data['TitreDeLaPage'] = 'Se connecter';
 
        /* TEST SI FORMULAIRE POSTE OU SI APPEL DIRECT (EN GET) */
        if (!$this->request->is('post')) {
            return view('Templates/Header', $data) // Renvoi formulaire de connexion
            . view('Visiteur/vue_SeConnecter')
            . view('Templates/Footer');
        }
        /* SI FORMULAIRE NON POSTE, LE CODE QUI SUIT N'EST PAS EXECUTE */
 
        /* VALIDATION DU FORMULAIRE */
        $reglesValidation = [ // Régles de validation
            'txtIdentifiant' => 'required',
            'txtMotDePasse' => 'required',
        ];
        if (!$this->validate($reglesValidation)) {
            /* formulaire non validé */
            $data['TitreDeLaPage'] = "Saisie incorrecte";
            return view('Templates/Header', $data)
            . view('Visiteur/vue_SeConnecter') // Renvoi formulaire de connexion
            . view('Templates/Footer');
        }
        /* SI FORMULAIRE NON VALIDE, LE CODE QUI SUIT N'EST PAS EXECUTE */
        /* RECHERCHE UTILISATEUR DANS BDD */
        $Identifiant = $this->request->getPost('txtIdentifiant');
        $MdP = $this->request->getPost('txtMotDePasse');
 
        /* on va chercher dans la BDD l'utilisateur correspondant aux id et mot de passe saisis */
        $modUtilisateur = new ModeleUtilisateur(); // instanciation modèle
        $condition = ['identifiant'=>$Identifiant,'motdepasse'=>$MdP];
        $utilisateurRetourne = $modUtilisateur->where($condition)->first();
        /* where : méthode, QueryBuilder, héritée de Model (), retourne,
        ici sous forme d'un objet, le résultat de la requête :
        SELECT * FROM utilisateur  WHERE identifiant='$pId' and motdepasse='$MotdePasse
        utilisateurRetourne = objet utilisateur ($returnType = 'object')
        */
 
        if ($utilisateurRetourne != null) {
            /* identifiant et mot de passe OK : identifiant et profil sont stockés en session */
            $session->set('identifiant', $utilisateurRetourne->identifiant);
            $session->set('profil', $utilisateurRetourne->profil);
            // profil = "SuperAdministrateur ou "Administrateur"
            $data['Identifiant'] = $Identifiant;
            echo view('Templates/Header', $data);
            echo view('Visiteur/vue_ConnexionReussie');
        } else {
            /* identifiant et/ou mot de passe OK : on renvoie le formulaire  */
            $data['TitreDeLaPage'] = "Identifiant ou/et Mot de passe inconnu(s)";
            return view('Templates/Header', $data)
            . view('Visiteur/vue_SeConnecter')
            . view('Templates/Footer');
        }
    } // Fin seConnecter

     public function seDeconnecter()
    {
        session()->destroy();
        return redirect()->to('seconnecter');
    } // Fin seDeconnecter

    /*public function voirLesRegions($noRegion = null)
    {
        $modRegion = new ModeleRegion(); //instanciation du modèle
        if ($noRegion === null)
        {
            $donnees['lesRegions'] = $modRegion->findAll();
            $donnees['TitreDeLaPage'] = "Liste des regions";
            return view('Templates/Header')
            . view('Visiteur/vue_VoirRegions', $donnees)
            . view('Templates/Footer');
        }else{
            $data['uneRegion'] = $modRegion->find($noRegion);
 
            if (empty($data['uneRegion'])) {
                throw\CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
            }
            $data['TitreDeLaPage'] = $data['uneRegion']->nomregion;
 
            return view('Templates/Header')
            . view('Visiteur/vue_VoirDetailUneRegion', $data)
            . view('Templates/Footer');
        }
    }*/

       public function voirLesRegions($noRegion = null)
    {
        $modRegion = new ModeleRegion(); //instanciation du modèle
        if ($noRegion === null)
        {
            $donnees['lesRegions'] = $modRegion->findAll();
            $donnees['TitreDeLaPage'] = "Liste des regions";
            return view('Templates/Header')
            . view('Visiteur/vue_VoirRegions', $donnees)
            . view('Templates/Footer');
        }else{
            $data['uneRegion'] = $modRegion->find($noRegion);
 
            if (empty($data['uneRegion'])) {
                throw\CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
            }

            $modPlante = new ModelePlante(); //instanciation du modèle
            $data['lesPlantes'] = $modPlante->getPlantesDUneRegion();
            $data['TitreDeLaPage'] = "Liste des plantes dans la region";

            return view('Templates/Header')
            . view('Visiteur/vue_VoirDetailUneRegion', $data)
            . view('Templates/Footer');
        }
    }
}