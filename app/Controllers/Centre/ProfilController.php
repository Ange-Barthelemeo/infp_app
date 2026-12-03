<?php

namespace App\Controllers\Centre;

use App\Controllers\BaseController;
use App\Models\UtilisateurModel;

class ProfilController extends BaseController
{
    public function index()
    {
        $session = session();
        if (!$session->get('logged_in')) {
            return redirect()->to('/login');
        }

        $userModel = new UtilisateurModel();
        $currentUser = $userModel->find($session->get('immutilisateur'));
        $codeCentre = $currentUser['CODECENTRE'] ?? null;

        $db = \Config\Database::connect();
        $centre = $codeCentre ? $db->table('CENTRE')->where('CODECENTRE', $codeCentre)->get()->getRowArray() : null;

        $data = [
            'immutilisateur' => $session->get('immutilisateur'),
            'nom'            => $session->get('nom'),
            'prenoms'        => $session->get('prenoms'),
            'user'           => $currentUser,
            'centre'         => $centre
        ];

        return view('responsable_centre/profile/index', $data);
    }

    public function update()
    {
        $session = session();
        $db = \Config\Database::connect();
        $userModel = new UtilisateurModel();
        $imm = $session->get('immutilisateur');

        $nom     = trim($this->request->getPost('nom'));
        $prenoms = trim($this->request->getPost('prenoms'));
        $pwd     = $this->request->getPost('password');
        $pwdConf = $this->request->getPost('password_confirm');

        $dataToUpdate = [
            'NOM'     => $nom,
            'PRENOMS' => $prenoms
        ];

        // Si l'utilisateur souhaite modifier son mot de passe
        if (!empty($pwd)) {
            if ($pwd !== $pwdConf) {
                return redirect()->back()->with('error', 'Les mots de passe ne correspondent pas.');
            }
            if (strlen($pwd) < 6) {
                return redirect()->back()->with('error', 'Le mot de passe doit contenir au moins 6 caractères.');
            }
            $dataToUpdate['MOTDEPASSE'] = password_hash($pwd, PASSWORD_DEFAULT);
        }

        $userModel->update($imm, $dataToUpdate);

        // Mettre à jour les données de session
        $session->set([
            'nom'     => $nom,
            'prenoms' => $prenoms
        ]);

        if (function_exists('enregistrer_log')) {
            enregistrer_log($imm, "Mise à jour du profil responsable");
        }

        return redirect()->to('/responsable/profile')->with('success', 'Profil mis à jour avec succès.');
    }
}