<?php

namespace App\Controllers\GestionnaireCentre;

use App\Controllers\BaseController;
use App\Models\UtilisateurModel;

class ResponsableController extends BaseController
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
        $search = trim((string) ($this->request->getGet('search') ?? ''));

        $builder = $db->table('UTILISATEUR');
        $builder->select('UTILISATEUR.*, CENTRE.NOMCENTRE');
        $builder->join('CENTRE', 'CENTRE.CODECENTRE = UTILISATEUR.CODECENTRE', 'left');
        $builder->where('UTILISATEUR.PROFIL', 'RESPONSABLE_CENTRE');

        if ($codeCentre) {
            $builder->where('UTILISATEUR.CODECENTRE', $codeCentre);
        }

        if ($search !== '') {
            $searchDigits = preg_replace('/\D/', '', $search);
            $builder->groupStart()
                ->like('UTILISATEUR.IMMUTILISATEUR', $search)
                ->orLike('UTILISATEUR.NOM', $search)
                ->orLike('UTILISATEUR.PRENOMS', $search)
                ->orLike('UTILISATEUR.EMAIL', $search)
                ->orLike('UTILISATEUR.TELEPHONE', $searchDigits !== '' ? $searchDigits : $search)
                ->orLike("CONCAT(UTILISATEUR.NOM, ' ', UTILISATEUR.PRENOMS)", $search)
                ->orLike("CONCAT(UTILISATEUR.PRENOMS, ' ', UTILISATEUR.NOM)", $search)
                ->groupEnd();
        }

        $builder->orderBy('UTILISATEUR.IMMUTILISATEUR', 'DESC');
        $responsables = $builder->get()->getResultArray();

        $centre = $codeCentre
            ? $db->table('CENTRE')->where('CODECENTRE', $codeCentre)->get()->getRowArray()
            : null;

        return view('gestionnaire/gestionnaire_centre/responsables/index', [
            'immutilisateur' => $session->get('immutilisateur'),
            'nom'            => $session->get('nom'),
            'prenoms'        => $session->get('prenoms'),
            'responsables'   => $responsables,
            'centre'         => $centre,
            'search'         => $search,
        ]);
    }

    public function create()
    {
        $session = session();
        if (!$session->get('logged_in')) {
            return redirect()->to('/login');
        }

        $userModel = new UtilisateurModel();
        $currentUser = $userModel->find($session->get('immutilisateur'));
        $codeCentre = $currentUser['CODECENTRE'] ?? null;

        $db = \Config\Database::connect();
        $centre = $codeCentre
            ? $db->table('CENTRE')->where('CODECENTRE', $codeCentre)->get()->getRowArray()
            : null;

        return view('gestionnaire/gestionnaire_centre/responsables/create', [
            'immutilisateur' => $session->get('immutilisateur'),
            'nom'            => $session->get('nom'),
            'prenoms'        => $session->get('prenoms'),
            'centre'         => $centre,
        ]);
    }

    public function store()
    {
        $session = session();
        if (!$session->get('logged_in')) {
            return redirect()->to('/login');
        }

        $userModel = new UtilisateurModel();
        $actorIm = (string) ($session->get('immutilisateur') ?? '');
        $currentUser = $userModel->find($actorIm);
        $codeCentre = $currentUser['CODECENTRE'] ?? null;

        if (!$codeCentre) {
            return redirect()->back()->withInput()->with('error', 'Aucun centre n\'est rattaché à votre compte gestionnaire.');
        }

        $rawIm     = trim((string) ($this->request->getPost('immutilisateur') ?? ''));
        $nom       = trim((string) ($this->request->getPost('nom') ?? ''));
        $prenoms   = trim((string) ($this->request->getPost('prenoms') ?? ''));
        $email     = trim((string) ($this->request->getPost('email') ?? ''));
        $telephone = trim((string) ($this->request->getPost('telephone') ?? ''));

        if ($rawIm === '' || $nom === '' || $prenoms === '' || $email === '') {
            return redirect()->back()->withInput()->with('error', 'Veuillez remplir tous les champs obligatoires.');
        }

        $chiffres = preg_replace('/\D/', '', $rawIm);
        if (strlen($chiffres) !== 6) {
            return redirect()->back()->withInput()->with('error', 'Le matricule (IM) doit comporter exactement 6 chiffres.');
        }

        if (! preg_match('/^[2-7]\d{5}$/', $chiffres)) {
            return redirect()->back()->withInput()->with(
                'error',
                'Le matricule (IM) du personnel doit obligatoirement commencer par un chiffre compris entre 2 et 7.'
            );
        }

        $imAffichage = substr($chiffres, 0, 3) . ' ' . substr($chiffres, 3, 3);
        $db = \Config\Database::connect();

        if ($this->imExisteDansBase($db, $chiffres)) {
            return redirect()->back()->withInput()->with(
                'error',
                'Ce matricule (IM : ' . $imAffichage . ') est déjà utilisé dans la base de données.'
            );
        }

        if ($telephone !== '') {
            $digitsTelephone = preg_replace('/\D/', '', $telephone);
            if ($this->telephoneExisteDansBase($db, $telephone, $digitsTelephone)) {
                return redirect()->back()->withInput()->with(
                    'error',
                    'Ce numéro de téléphone (' . $telephone . ') est déjà utilisé dans la base de données par un autre utilisateur ou formateur.'
                );
            }
        }

        if ($userModel->where('EMAIL', $email)->first()) {
            return redirect()->back()->withInput()->with('error', 'Cette adresse e-mail est déjà utilisée par un autre compte.');
        }

        $defaultPassword = '1234';
        $data = [
            'IMMUTILISATEUR'     => $chiffres,
            'NOM'                => $nom,
            'PRENOMS'            => $prenoms,
            'CODEDIRECTION'      => null,
            'CODECENTRE'         => $codeCentre,
            'EMAIL'              => $email,
            'TELEPHONE'          => $telephone !== '' ? $telephone : null,
            'PROFIL'             => 'RESPONSABLE_CENTRE',
            'MOTDEPASSE'         => password_hash($defaultPassword, PASSWORD_BCRYPT),
            'ACTIF'              => 1,
            'PREMIERE_CONNEXION' => 1,
        ];

        $userModel->insert($data);

        $telLog = $telephone !== '' ? " - Tél : {$telephone}" : '';
        $this->enregistrerLog(
            $db,
            $actorIm,
            "Création du compte responsable de centre : {$chiffres} ({$nom} {$prenoms}){$telLog} - Centre : {$codeCentre}"
        );

        return redirect()->to('/centre/responsables')->with('success', 'Compte responsable créé avec succès.');
    }

    public function toggleStatus($im)
    {
        $session = session();
        if (!$session->get('logged_in')) {
            return redirect()->to('/login');
        }

        $userModel = new UtilisateurModel();
        $actorIm = (string) ($session->get('immutilisateur') ?? '');
        $currentUser = $userModel->find($actorIm);
        $codeCentre = $currentUser['CODECENTRE'] ?? null;

        $imDecoded = urldecode((string) $im);
        $user = $userModel->where('IMMUTILISATEUR', $imDecoded)
            ->where('PROFIL', 'RESPONSABLE_CENTRE')
            ->where('CODECENTRE', $codeCentre)
            ->first();

        if ($user) {
            $newStatus = $user['ACTIF'] ? 0 : 1;
            $userModel->update($imDecoded, ['ACTIF' => $newStatus]);

            $statusLabel = $newStatus ? 'Activation' : 'Désactivation';
            $nomComplet  = trim((string) (($user['NOM'] ?? '') . ' ' . ($user['PRENOMS'] ?? '')));
            $cibleLog    = $nomComplet !== '' ? "{$user['IMMUTILISATEUR']} ({$nomComplet})" : $user['IMMUTILISATEUR'];
            $centreLog   = !empty($user['CODECENTRE']) ? " - Centre : {$user['CODECENTRE']}" : '';

            $db = \Config\Database::connect();
            $this->enregistrerLog($db, $actorIm, "{$statusLabel} du compte responsable de centre : {$cibleLog}{$centreLog}");

            $message = $newStatus
                ? 'Compte responsable activé avec succès.'
                : 'Compte responsable désactivé avec succès.';

            return redirect()->to('/centre/responsables')->with('success', $message);
        }

        return redirect()->to('/centre/responsables')->with('error', 'Responsable introuvable ou non autorisé.');
    }

    private function imExisteDansBase($db, string $cleanIm): bool
    {
        if ($cleanIm === '') {
            return false;
        }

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

            $exists = $db->table($table)
                ->where("REPLACE(REPLACE({$colonne}, ' ', ''), '-', '')", $cleanIm)
                ->countAllResults();

            if ($exists > 0) {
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

        if (function_exists('enregistrer_log')) {
            enregistrer_log($immUtilisateur, trim($action));
            return;
        }

        if (function_exists('log_audit')) {
            log_audit(trim($action), $immUtilisateur);
            return;
        }

        $db->table('AUDIT_LOG')->insert([
            'IMMUTILISATEUR' => $immUtilisateur,
            'ACTION'         => trim($action),
            'DATEACTION'     => date('Y-m-d H:i:s'),
        ]);
    }
}