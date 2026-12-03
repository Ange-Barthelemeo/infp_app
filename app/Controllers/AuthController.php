<?php

namespace App\Controllers;

use App\Controllers\BaseController;

class AuthController extends BaseController
{
    public function login()
    {
        return view('auth/login');
    }

    public function attemptLogin()
    {
        $session = session();
        $model = new \App\Models\UtilisateurModel();

        $rawIm = trim((string) ($this->request->getPost('immutilisateur') ?? ''));
        $im = preg_replace('/\D/', '', $rawIm);
        $password = (string) ($this->request->getPost('motdepasse') ?? '');

        if ($im === '' || $password === '') {
            return redirect()->back()->withInput()->with('error', 'Veuillez remplir tous les champs.');
        }

        if (strlen($im) !== 6) {
            return redirect()->back()->withInput()->with('error', 'Le matricule (IM) doit comporter exactement 6 chiffres.');
        }

        // Recherche toujours sur l'IM normalisé sans espace (format XXXXXX)
        $user = $model->where('IMMUTILISATEUR', $im)->first();

        if ($user) {
            // Vérifier si le compte est actif
            if (isset($user['ACTIF']) && (int) $user['ACTIF'] === 0) {
                return redirect()->back()->withInput()->with('error', 'Votre compte est actuellement inactif ou bloqué. Contactez l\'administrateur.');
            }

            // Vérification du mot de passe
            if (password_verify($password, (string) ($user['MOTDEPASSE'] ?? ''))) {
                // Succès : réinitialiser le compteur de tentatives échouées
                $model->update($user['IMMUTILISATEUR'], ['TENTATIVES_ECHOUEES' => 0]);

                $profil = strtoupper(trim((string) ($user['PROFIL'] ?? '')));

                $sessionData = [
                    'immutilisateur' => $user['IMMUTILISATEUR'],
                    'nom'            => $user['NOM'] ?? '',
                    'prenoms'        => $user['PRENOMS'] ?? '',
                    'profil'         => $profil,
                    'codecentre'     => $user['CODECENTRE'] ?? null,
                    'codedirection'  => $user['CODEDIRECTION'] ?? null,
                    'logged_in'      => true,
                ];
                $session->set($sessionData);

                // L'administrateur n'est jamais soumis au processus de première connexion
                if ($profil !== 'ADMIN' && isset($user['PREMIERE_CONNEXION']) && (int) $user['PREMIERE_CONNEXION'] === 1) {
                    return redirect()->to('/changer-mot-de-passe-initial');
                }

                return $this->redirectByProfil($profil);
            }

            // Échec du mot de passe : incrémenter les tentatives échouées
            $maxAttempts = (int) get_setting('max_login_attempts', 5);
            $attempts = (int) ($user['TENTATIVES_ECHOUEES'] ?? 0) + 1;

            if ($attempts >= $maxAttempts) {
                $model->update($user['IMMUTILISATEUR'], [
                    'TENTATIVES_ECHOUEES' => $attempts,
                    'ACTIF'               => 0,
                ]);

                return redirect()->back()->withInput()->with('error', 'Votre compte a été bloqué suite à un nombre trop élevé de tentatives infructueuses.');
            }

            $model->update($user['IMMUTILISATEUR'], [
                'TENTATIVES_ECHOUEES' => $attempts,
            ]);

            return redirect()->back()->withInput()->with('error', 'Matricule ou mot de passe incorrect. (Tentative ' . $attempts . '/' . $maxAttempts . ')');
        }

        return redirect()->back()->withInput()->with('error', 'Matricule ou mot de passe incorrect.');
    }

    private function redirectByProfil(string $profil)
    {
        switch ($profil) {
            case 'ADMIN':
                return redirect()->to('/dashboard');
            case 'GESTIONNAIRE_CENTRAL':
                return redirect()->to('/gestionnaire/dashboard');
            case 'GESTIONNAIRE_CENTRE':
                return redirect()->to('/centre/dashboard');
            case 'RESPONSABLE_CENTRE':
                return redirect()->to('/responsable/dashboard');
            default:
                return redirect()->to('/login')->with('error', 'Profil utilisateur non reconnu.');
        }
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/login');
    }
}