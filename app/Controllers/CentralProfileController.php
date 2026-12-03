<?php

namespace App\Controllers;

use App\Controllers\BaseController;

class CentralProfileController extends BaseController
{
    public function index()
    {
        $session = session();
        if (!$session->get('logged_in')) {
            return redirect()->to('/login');
        }

        $db = \Config\Database::connect();
        $im = (string) $session->get('immutilisateur');
        $utilisateur = $db->table('UTILISATEUR')
            ->where('IMMUTILISATEUR', $im)
            ->get()
            ->getRowArray();

        return view('gestionnaire/profile/index', [
            'immutilisateur' => $im,
            'nom'            => $utilisateur['NOM'] ?? $session->get('nom'),
            'prenoms'        => $utilisateur['PRENOMS'] ?? $session->get('prenoms'),
            'email'          => $utilisateur['EMAIL'] ?? '',
            'utilisateur'    => $utilisateur,
        ]);
    }

    public function update()
    {
        $session = session();
        if (!$session->get('logged_in')) {
            return redirect()->to('/login');
        }

        $db = \Config\Database::connect();
        $request = service('request');
        $im = (string) $session->get('immutilisateur');

        $nom          = trim((string) ($request->getPost('NOM') ?? ''));
        $prenoms      = trim((string) ($request->getPost('PRENOMS') ?? ''));
        $email        = trim((string) ($request->getPost('EMAIL') ?? ''));
        $ancienMdp    = (string) ($request->getPost('ANCIEN_MDP') ?? '');
        $nouveauMdp   = (string) ($request->getPost('NOUVEAU_MDP') ?? '');
        $confirmerMdp = (string) ($request->getPost('CONFIRMER_MDP') ?? '');

        $utilisateur = $db->table('UTILISATEUR')
            ->where('IMMUTILISATEUR', $im)
            ->get()
            ->getRowArray();

        if (!$utilisateur) {
            return redirect()->back()->withInput()->with('error', 'Utilisateur introuvable.');
        }

        $updateData = [
            'NOM'     => $nom,
            'PRENOMS' => $prenoms,
            'EMAIL'   => $email,
        ];

        $mdpModifie = false;
        if ($ancienMdp !== '' || $nouveauMdp !== '' || $confirmerMdp !== '') {
            if ($ancienMdp === '' || $nouveauMdp === '' || $confirmerMdp === '') {
                return redirect()->back()->withInput()->with('error', 'Veuillez remplir tous les champs de mot de passe pour effectuer une modification.');
            }
            if (!password_verify($ancienMdp, (string) $utilisateur['MOTDEPASSE'])) {
                return redirect()->back()->withInput()->with('error', 'L\'ancien mot de passe est incorrect.');
            }
            if (strlen($nouveauMdp) < 8) {
                return redirect()->back()->withInput()->with('error', 'Le nouveau mot de passe doit contenir au moins 8 caractères.');
            }
            if ($nouveauMdp !== $confirmerMdp) {
                return redirect()->back()->withInput()->with('error', 'Les nouveaux mots de passe ne correspondent pas.');
            }
            $updateData['MOTDEPASSE'] = password_hash($nouveauMdp, PASSWORD_DEFAULT);
            $mdpModifie = true;
        }

        $db->table('UTILISATEUR')
            ->where('IMMUTILISATEUR', $im)
            ->update($updateData);

        $session->set([
            'nom'     => $nom,
            'prenoms' => $prenoms,
        ]);

        $detailMdp = $mdpModifie ? ' et mot de passe' : '';
        $this->enregistrerLog($db, $im, "Modification des informations du profil gestionnaire central : {$im} ({$nom} {$prenoms}){$detailMdp}");

        return redirect()->to('/gestionnaire/profile')->with('success', 'Profil mis à jour avec succès.');
    }

    private function enregistrerLog($db, string $immUtilisateur, string $action): void
    {
        if ($immUtilisateur === '' || trim($action) === '') {
            return;
        }

        $db->table('AUDIT_LOG')->insert([
            'IMMUTILISATEUR' => $immUtilisateur,
            'ACTION'         => trim($action),
            'DATEACTION'     => date('Y-m-d H:i:s'),
        ]);
    }
}