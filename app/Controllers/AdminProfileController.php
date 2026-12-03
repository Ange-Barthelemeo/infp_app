<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\UtilisateurModel;

class AdminProfileController extends BaseController
{
    public function index()
    {
        $session = session();
        if (!$session->get('logged_in')) {
            return redirect()->to('/login');
        }

        $model = new UtilisateurModel();
        $imNormalise = preg_replace('/\D/', '', (string) ($session->get('immutilisateur') ?? ''));
        $admin = $model->where('IMMUTILISATEUR', $imNormalise)->first();

        if (!$admin) {
            return redirect()->to('/logout');
        }

        $nom     = $admin['NOM'] ?? ($session->get('nom') ?? '');
        $prenoms = $admin['PRENOMS'] ?? ($session->get('prenoms') ?? '');

        $session->set([
            'immutilisateur' => $admin['IMMUTILISATEUR'],
            'nom'            => $nom,
            'prenoms'        => $prenoms,
        ]);

        return view('admin/profile/index', [
            'immutilisateur' => $admin['IMMUTILISATEUR'],
            'nom'            => $nom,
            'prenoms'        => $prenoms,
            'admin'          => $admin,
        ]);
    }

    public function update()
    {
        $session = session();
        if (!$session->get('logged_in')) {
            return redirect()->to('/login');
        }

        $model = new UtilisateurModel();
        $im = preg_replace('/\D/', '', (string) ($session->get('immutilisateur') ?? ''));
        $admin = $model->where('IMMUTILISATEUR', $im)->first();

        if (!$admin) {
            return redirect()->to('/logout');
        }

        $nom     = trim((string) ($this->request->getPost('nom') ?? ''));
        $prenoms = trim((string) ($this->request->getPost('prenoms') ?? ''));
        $email   = trim((string) ($this->request->getPost('email') ?? ''));

        $ancienPassword  = (string) ($this->request->getPost('ancien_motdepasse') ?? '');
        $nouveauPassword = (string) ($this->request->getPost('nouveau_motdepasse') ?? '');
        $confirmPassword = (string) ($this->request->getPost('confirm_motdepasse') ?? '');

        if ($nom === '' || $prenoms === '' || $email === '') {
            return redirect()->back()->withInput()->with('error', 'Veuillez renseigner le nom, les prénoms et l\'adresse e-mail.');
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return redirect()->back()->withInput()->with('error', 'L\'adresse e-mail saisie n\'est pas valide.');
        }

        // Vérification de l'unicité de l'e-mail sur un autre compte
        $existantEmail = $model->where('EMAIL', $email)
            ->where('IMMUTILISATEUR !=', $im)
            ->first();
        if ($existantEmail) {
            return redirect()->back()->withInput()->with('error', 'Cette adresse e-mail est déjà utilisée par un autre compte.');
        }

        $data = [
            'NOM'     => $nom,
            'PRENOMS' => $prenoms,
            'EMAIL'   => $email,
        ];

        // Traitement sécurisé du mot de passe s'il est renseigné
        if ($nouveauPassword !== '' || $confirmPassword !== '' || $ancienPassword !== '') {
            if ($ancienPassword === '' || !password_verify($ancienPassword, (string) ($admin['MOTDEPASSE'] ?? ''))) {
                return redirect()->back()->withInput()->with('error', 'L\'ancien mot de passe est incorrect.');
            }

            if ($nouveauPassword === '') {
                return redirect()->back()->withInput()->with('error', 'Veuillez saisir un nouveau mot de passe.');
            }

            if ($nouveauPassword !== $confirmPassword) {
                return redirect()->back()->withInput()->with('error', 'Les nouveaux mots de passe ne correspondent pas.');
            }

            if (strlen($nouveauPassword) < 8) {
                return redirect()->back()->withInput()->with('error', 'Le nouveau mot de passe doit contenir au moins 8 caractères.');
            }

            $data['MOTDEPASSE'] = password_hash($nouveauPassword, PASSWORD_BCRYPT);
        }

        $model->update($im, $data);

        // Mettre à jour les données en session pour la sidebar et le reste de l'application
        $session->set([
            'nom'     => $nom,
            'prenoms' => $prenoms,
        ]);

        if (function_exists('enregistrer_log')) {
            enregistrer_log($im, 'Mise à jour du profil administrateur (' . $im . ')');
        }

        return redirect()->to('/admin/profile')->with('success', 'Profil administrateur mis à jour avec succès.');
    }
}
