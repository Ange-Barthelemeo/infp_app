<?php

namespace App\Controllers;

use App\Controllers\BaseController;

class CentralUtilisateurController extends BaseController
{
    public function index()
    {
        $session = session();
        if (!$session->get('logged_in')) {
            return redirect()->to('/login');
        }

        $db = \Config\Database::connect();
        $request = service('request');
        $search = trim((string) ($request->getGet('search') ?? ''));
        $filtreCentre = trim((string) ($request->getGet('centre') ?? ''));

        $builder = $db->table('UTILISATEUR')
            ->select('UTILISATEUR.*, CENTRE.NOMCENTRE, DIRECTION.NOMDIRECTION')
            ->join('CENTRE', 'CENTRE.CODECENTRE = UTILISATEUR.CODECENTRE', 'left')
            ->join('DIRECTION', 'DIRECTION.CODEDIRECTION = UTILISATEUR.CODEDIRECTION', 'left')
            ->where('UTILISATEUR.PROFIL', 'GESTIONNAIRE_CENTRE');

        if ($search !== '') {
            $builder->groupStart()
                ->like('UTILISATEUR.NOM', $search)
                ->orLike('UTILISATEUR.PRENOMS', $search)
                ->orLike('UTILISATEUR.IMMUTILISATEUR', $search)
                ->orLike('UTILISATEUR.EMAIL', $search)
                ->groupEnd();
        }

        if ($filtreCentre !== '') {
            $builder->where('UTILISATEUR.CODECENTRE', $filtreCentre);
        }

        $users = $builder->orderBy('UTILISATEUR.NOM', 'ASC')->get()->getResultArray();
        $centres = $db->table('CENTRE')->where('STATUT', 1)->orderBy('NOMCENTRE', 'ASC')->get()->getResultArray();

        return view('gestionnaire/utilisateurs/index', [
            'immutilisateur' => $session->get('immutilisateur'),
            'nom'            => $session->get('nom'),
            'prenoms'        => $session->get('prenoms'),
            'users'          => $users,
            'centres'        => $centres,
            'search'         => $search,
            'filtreCentre'   => $filtreCentre,
        ]);
    }

    public function create()
    {
        $session = session();
        if (!$session->get('logged_in')) {
            return redirect()->to('/login');
        }

        $db = \Config\Database::connect();
        $centres = $db->table('CENTRE')->where('STATUT', 1)->orderBy('NOMCENTRE', 'ASC')->get()->getResultArray();

        return view('gestionnaire/utilisateurs/create', [
            'immutilisateur' => $session->get('immutilisateur'),
            'nom'            => $session->get('nom'),
            'prenoms'        => $session->get('prenoms'),
            'centres'        => $centres,
        ]);
    }

    public function store()
    {
        $session = session();
        if (!$session->get('logged_in')) {
            return redirect()->to('/login');
        }

        $db = \Config\Database::connect();
        $request = service('request');
        $actorIm = (string) $session->get('immutilisateur');

        $im         = trim((string) ($request->getPost('IMMUTILISATEUR') ?? ''));
        $nom        = trim((string) ($request->getPost('NOM') ?? ''));
        $prenoms    = trim((string) ($request->getPost('PRENOMS') ?? ''));
        $email      = trim((string) ($request->getPost('EMAIL') ?? ''));
        $telephone  = trim((string) ($request->getPost('TELEPHONE') ?? ''));
        $codeCentre = trim((string) ($request->getPost('CODECENTRE') ?? ''));
        $profil     = 'GESTIONNAIRE_CENTRE';

        if (empty($im) || empty($nom) || empty($prenoms) || empty($email) || empty($codeCentre)) {
            return redirect()->back()->withInput()->with('error', 'Veuillez remplir tous les champs obligatoires, y compris le centre.');
        }

        // Vérification : le numéro matricule (IM) doit commencer par un chiffre entre 2 et 7
        $cleanIm = preg_replace('/\D/', '', $im);
        if (! $this->matriculeCommenceParDeuxASept($cleanIm)) {
            return redirect()->back()->withInput()->with(
                'error',
                'Le numéro matricule (' . $im . ') doit obligatoirement commencer par un chiffre compris entre 2 et 7.'
            );
        }

        $imToCheck = $cleanIm;

        // 1. Nettoyage IM et vérification globale d'unicité dans toute la base
        if ($this->imExisteDansBase($db, $imToCheck)) {
            $imFormate = (strlen($cleanIm) === 6)
                ? substr($cleanIm, 0, 3) . ' ' . substr($cleanIm, 3, 3)
                : $im;

            return redirect()->back()->withInput()->with(
                'error',
                'Cet identifiant IM (' . $imFormate . ') est déjà utilisé dans la base de données.'
            );
        }

        // 2. Vérification globale de l'unicité du numéro de téléphone dans toute la base
        if ($telephone !== '') {
            $digitsTelephone = preg_replace('/\D/', '', $telephone);
            if ($this->telephoneExisteDansBase($db, $telephone, $digitsTelephone)) {
                return redirect()->back()->withInput()->with(
                    'error',
                    'Ce numéro de téléphone (' . $telephone . ') est déjà utilisé dans la base de données par un autre utilisateur ou formateur.'
                );
            }
        }

        $motDePasseDefaut = password_hash('12345678', PASSWORD_DEFAULT);

        $db->table('UTILISATEUR')->insert([
            'IMMUTILISATEUR'     => $imToCheck,
            'NOM'                => $nom,
            'PRENOMS'            => $prenoms,
            'EMAIL'              => $email,
            'TELEPHONE'          => $telephone !== '' ? $telephone : null,
            'CODECENTRE'         => $codeCentre,
            'CODEDIRECTION'      => null,
            'PROFIL'             => $profil,
            'MOTDEPASSE'         => $motDePasseDefaut,
            'ACTIF'              => 1,
            'PREMIERE_CONNEXION' => 1,
        ]);

        $this->enregistrerLog($db, $actorIm, "Création du compte gestionnaire de centre : {$imToCheck} ({$nom} {$prenoms}) - Centre : {$codeCentre}");

        return redirect()->to('/gestionnaire/utilisateurs')->with('success', 'Compte Gestionnaire de Centre créé avec succès (Mot de passe par défaut : 12345678).');
    }

    public function toggleStatus($im)
    {
        $session = session();
        if (!$session->get('logged_in')) {
            return redirect()->to('/login');
        }

        $db = \Config\Database::connect();
        $actorIm = (string) $session->get('immutilisateur');
        $cleanIm = preg_replace('/\D/', '', (string) $im);

        $user = $db->table('UTILISATEUR')
            ->where("REPLACE(IMMUTILISATEUR, ' ', '')", $cleanIm !== '' ? $cleanIm : $im)
            ->where('PROFIL', 'GESTIONNAIRE_CENTRE')
            ->get()
            ->getRowArray();

        if (!$user) {
            return redirect()->to('/gestionnaire/utilisateurs')->with('error', 'Utilisateur introuvable.');
        }

        $nouveauStatut = (($user['ACTIF'] ?? 1) == 1) ? 0 : 1;
        $db->table('UTILISATEUR')
            ->where('IMMUTILISATEUR', $user['IMMUTILISATEUR'])
            ->update(['ACTIF' => $nouveauStatut]);

        $libelleEtat = ($nouveauStatut == 1) ? 'Activation' : 'Désactivation';
        $nomComplet  = trim((string) (($user['NOM'] ?? '') . ' ' . ($user['PRENOMS'] ?? '')));
        $this->enregistrerLog($db, $actorIm, "{$libelleEtat} du compte gestionnaire de centre : {$user['IMMUTILISATEUR']} ({$nomComplet})");

        $message = ($nouveauStatut == 1) ? 'Compte activé avec succès.' : 'Compte désactivé avec succès.';
        return redirect()->to('/gestionnaire/utilisateurs')->with('success', $message);
    }

    private function matriculeCommenceParDeuxASept(string $cleanIm): bool
    {
        return $cleanIm !== '' && (bool) preg_match('/^[2-7]\d*$/', $cleanIm);
    }

    private function imExisteDansBase($db, string $imValue): bool
    {
        $cleanIm = preg_replace('/\D/', '', $imValue);
        $dbName = $db->getDatabase();

        $colonnes = $db->query("
            SELECT c.TABLE_NAME, c.COLUMN_NAME
            FROM INFORMATION_SCHEMA.COLUMNS c
            INNER JOIN INFORMATION_SCHEMA.TABLES t
                ON t.TABLE_SCHEMA = c.TABLE_SCHEMA
               AND t.TABLE_NAME = c.TABLE_NAME
            WHERE c.TABLE_SCHEMA = ?
              AND t.TABLE_TYPE = 'BASE TABLE'
              AND (
                  c.COLUMN_NAME IN ('IMMFORMATEUR', 'IMMUTILISATEUR')
                  OR c.COLUMN_NAME LIKE '%IMM%'
              )
        ", [$dbName])->getResultArray();

        foreach ($colonnes as $col) {
            $table = $col['TABLE_NAME'];
            $colonne = $col['COLUMN_NAME'];

            $builder = $db->table($table);
            if ($cleanIm !== '') {
                $builder->groupStart()
                    ->where($colonne, $imValue)
                    ->orWhere("REPLACE(REPLACE({$colonne}, ' ', ''), '-', '')", $cleanIm)
                    ->groupEnd();
            } else {
                $builder->where($colonne, $imValue);
            }

            if ($builder->countAllResults() > 0) {
                return true;
            }
        }

        return false;
    }

    private function telephoneExisteDansBase($db, string $rawTelephone, string $digitsTelephone): bool
    {
        $dbName = $db->getDatabase();

        $colonnes = $db->query("
            SELECT c.TABLE_NAME, c.COLUMN_NAME
            FROM INFORMATION_SCHEMA.COLUMNS c
            INNER JOIN INFORMATION_SCHEMA.TABLES t
                ON t.TABLE_SCHEMA = c.TABLE_SCHEMA
               AND t.TABLE_NAME = c.TABLE_NAME
            WHERE c.TABLE_SCHEMA = ?
              AND t.TABLE_TYPE = 'BASE TABLE'
              AND (
                  c.COLUMN_NAME IN ('TELEPHONE', 'CONTACTFORMATEUR')
                  OR c.COLUMN_NAME LIKE 'TEL%'
                  OR c.COLUMN_NAME LIKE 'TELEPHONE%'
                  OR c.COLUMN_NAME LIKE 'CONTACT%'
              )
        ", [$dbName])->getResultArray();

        $variantes = array_unique(array_filter([
            trim($rawTelephone),
            $digitsTelephone,
            preg_replace('/^261/', '', $digitsTelephone),
        ]));

        foreach ($colonnes as $col) {
            $table = $col['TABLE_NAME'];
            $colonne = $col['COLUMN_NAME'];

            foreach ($variantes as $val) {
                $cleanVal = preg_replace('/\D/', '', (string) $val);
                if ($cleanVal === '') {
                    continue;
                }

                $exists = $db->table($table)
                    ->groupStart()
                        ->where($colonne, $val)
                        ->orWhere("REPLACE(REPLACE(REPLACE({$colonne}, ' ', ''), '+', ''), '-', '')", $cleanVal)
                    ->groupEnd()
                    ->countAllResults();

                if ($exists > 0) {
                    return true;
                }
            }
        }

        return false;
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