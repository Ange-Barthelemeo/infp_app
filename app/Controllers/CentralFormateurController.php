<?php

namespace App\Controllers;

use App\Controllers\BaseController;

class CentralFormateurController extends BaseController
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

        $builder = $db->table('FORMATEUR')
            ->select('FORMATEUR.*, CENTRE.NOMCENTRE, CENTRE.LOCALISATION, PERMANENT.IMMFORMATEUR, VACATAIRE.CODEVAC')
            ->join('CENTRE', 'CENTRE.CODECENTRE = FORMATEUR.CODECENTRE', 'inner')
            ->join('PERMANENT', 'PERMANENT.NUMCINFORM = FORMATEUR.NUMCINFORM', 'left')
            ->join('VACATAIRE', 'VACATAIRE.NUMCINFORM = FORMATEUR.NUMCINFORM', 'left')
            ->where('CENTRE.STATUT', 1);

        if ($search !== '') {
            $searchDigits = preg_replace('/\D/', '', $search);
            $builder->groupStart()
                ->like('FORMATEUR.NOMFORMATEUR', $search)
                ->orLike('FORMATEUR.PRENOMFORMATEUR', $search)
                ->orLike('FORMATEUR.NUMCINFORM', $searchDigits !== '' ? $searchDigits : $search)
                ->orLike('FORMATEUR.CONTACTFORMATEUR', $search)
                ->orLike('FORMATEUR.ADRESSEFORMATEUR', $search)
                ->orLike('CENTRE.NOMCENTRE', $search)
                ->orLike('PERMANENT.IMMFORMATEUR', $search)
                ->orLike('VACATAIRE.CODEVAC', $search)
                ->groupEnd();
        }

        $formateurs = $builder->orderBy('FORMATEUR.NOMFORMATEUR', 'ASC')
            ->get()
            ->getResultArray();

        $totalPermanents = 0;
        $totalVacataires = 0;
        foreach ($formateurs as $f) {
            if (!empty($f['IMMFORMATEUR'])) {
                $totalPermanents++;
            } else {
                $totalVacataires++;
            }
        }

        return view('gestionnaire/formateurs/index', [
            'immutilisateur'  => $session->get('immutilisateur'),
            'nom'             => $session->get('nom'),
            'prenoms'         => $session->get('prenoms'),
            'formateurs'      => $formateurs,
            'totalPermanents' => $totalPermanents,
            'totalVacataires' => $totalVacataires,
            'search'          => $search,
        ]);
    }

    public function create()
    {
        $session = session();
        if (!$session->get('logged_in')) {
            return redirect()->to('/login');
        }

        $db = \Config\Database::connect();
        $centres = $db->table('CENTRE')
            ->where('STATUT', 1)
            ->orderBy('NOMCENTRE', 'ASC')
            ->get()
            ->getResultArray();

        return view('gestionnaire/formateurs/create', [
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

        $rawCin        = trim((string) ($request->getPost('NUMCINFORM') ?? ''));
        $codeCentre    = trim((string) ($request->getPost('CODECENTRE') ?? ''));
        $nom           = trim((string) ($request->getPost('NOMFORMATEUR') ?? ''));
        $prenom        = trim((string) ($request->getPost('PRENOMFORMATEUR') ?? ''));
        $contact       = trim((string) ($request->getPost('CONTACTFORMATEUR') ?? ''));
        $adresse       = trim((string) ($request->getPost('ADRESSEFORMATEUR') ?? ''));
        $typeFormateur = trim((string) ($request->getPost('TYPE_FORMATEUR') ?? 'vacataire'));
        $imFormateur   = trim((string) ($request->getPost('IMMFORMATEUR') ?? ''));

        $numCin = preg_replace('/\D/', '', $rawCin);
        if (strlen($numCin) !== 12) {
            return redirect()->back()->withInput()->with('error', 'Le numéro de CIN doit comporter exactement 12 chiffres.');
        }

        $existeCinFormateur = $db->table('FORMATEUR')
            ->where("REPLACE(NUMCINFORM, ' ', '')", $numCin)
            ->get()
            ->getRowArray();

        if ($existeCinFormateur) {
            return redirect()->back()->withInput()->with('error', 'Ce numéro de CIN est déjà utilisé par un autre utilisateur dans la base de données.');
        }

        if ($db->tableExists('ELEVE') && $db->fieldExists('NUMCINELEVE', 'ELEVE')) {
            $existeCinEleve = $db->table('ELEVE')
                ->where("REPLACE(NUMCINELEVE, ' ', '')", $numCin)
                ->get()
                ->getRowArray();

            if ($existeCinEleve) {
                return redirect()->back()->withInput()->with('error', 'Ce numéro de CIN est déjà utilisé par un autre utilisateur dans la base de données.');
            }
        }

        if ($contact !== '') {
            $digitsContact = preg_replace('/\D/', '', $contact);
            if ($this->telephoneExisteDansBase($db, $contact, $digitsContact)) {
                return redirect()->back()->withInput()->with(
                    'error',
                    'Ce numéro de téléphone (' . $contact . ') est déjà utilisé dans la base de données par un autre utilisateur ou formateur.'
                );
            }
        }

        $cleanIm = '';
        if ($typeFormateur === 'permanent') {
            $cleanIm = preg_replace('/\D/', '', $imFormateur);
            if (strlen($cleanIm) !== 6) {
                return redirect()->back()->withInput()->with('error', 'L\'IM est obligatoire et doit comporter exactement 6 chiffres pour un formateur permanent.');
            }

            if (! preg_match('/^[2-7]\d{5}$/', $cleanIm)) {
                return redirect()->back()->withInput()->with(
                    'error',
                    'Le matricule (IM) du formateur permanent doit obligatoirement commencer par un chiffre compris entre 2 et 7.'
                );
            }

            if ($this->imExisteDansBase($db, $cleanIm)) {
                $imFormate = substr($cleanIm, 0, 3) . ' ' . substr($cleanIm, 3, 3);
                return redirect()->back()->withInput()->with(
                    'error',
                    'Cet identifiant IM (' . $imFormate . ') est déjà utilisé dans la base de données par un autre utilisateur ou formateur.'
                );
            }
        }

        $db->transStart();

        $db->table('FORMATEUR')->insert([
            'NUMCINFORM'       => $numCin,
            'CODECENTRE'       => $codeCentre,
            'NOMFORMATEUR'     => $nom,
            'PRENOMFORMATEUR'  => $prenom !== '' ? $prenom : null,
            'CONTACTFORMATEUR' => $contact !== '' ? $contact : null,
            'NATIONALITE'      => 'Malagasy',
            'EST_ACTIF'        => 1,
            'ADRESSEFORMATEUR' => $adresse !== '' ? $adresse : null,
        ]);

        $codeVac = '';
        if ($typeFormateur === 'permanent') {
            $db->table('PERMANENT')->insert([
                'NUMCINFORM'   => $numCin,
                'IMMFORMATEUR' => $cleanIm,
            ]);
        } else {
            $codeVac = 'VAC-' . date('Y') . '-' . strtoupper(substr(uniqid(), -4));
            $db->table('VACATAIRE')->insert([
                'NUMCINFORM' => $numCin,
                'CODEVAC'    => $codeVac,
            ]);
        }

        $db->transComplete();

        if ($db->transStatus() === false) {
            return redirect()->back()->withInput()->with('error', 'Erreur lors de l\'enregistrement du formateur (vérifiez l\'unicité du CIN, du téléphone et des identifiants).');
        }

        $nomComplet = trim($nom . ' ' . $prenom);
        $statutLog  = ($typeFormateur === 'permanent')
            ? 'Permanent - IM ' . substr($cleanIm, 0, 3) . ' ' . substr($cleanIm, 3, 3)
            : 'Vacataire (' . $codeVac . ')';

        $this->enregistrerLog($db, $actorIm, "Création du formateur : {$numCin} ({$nomComplet}) - {$statutLog}, Centre : {$codeCentre}");

        return redirect()->to('/gestionnaire/formateurs')->with('success', 'Formateur ajouté avec succès.');
    }

    public function edit($numCin)
    {
        $session = session();
        if (!$session->get('logged_in')) {
            return redirect()->to('/login');
        }

        $db = \Config\Database::connect();
        $cleanCin = preg_replace('/\D/', '', (string) $numCin);

        $formateur = $db->table('FORMATEUR')
            ->select('FORMATEUR.*, PERMANENT.IMMFORMATEUR, VACATAIRE.CODEVAC')
            ->join('PERMANENT', 'PERMANENT.NUMCINFORM = FORMATEUR.NUMCINFORM', 'left')
            ->join('VACATAIRE', 'VACATAIRE.NUMCINFORM = FORMATEUR.NUMCINFORM', 'left')
            ->where("REPLACE(FORMATEUR.NUMCINFORM, ' ', '')", $cleanCin !== '' ? $cleanCin : $numCin)
            ->get()
            ->getRowArray();

        if (!$formateur) {
            return redirect()->to('/gestionnaire/formateurs')->with('error', 'Formateur introuvable.');
        }

        $centres = $db->table('CENTRE')
            ->where('STATUT', 1)
            ->orderBy('NOMCENTRE', 'ASC')
            ->get()
            ->getResultArray();

        return view('gestionnaire/formateurs/edit', [
            'immutilisateur' => $session->get('immutilisateur'),
            'nom'            => $session->get('nom'),
            'prenoms'        => $session->get('prenoms'),
            'formateur'      => $formateur,
            'centres'        => $centres,
        ]);
    }

    public function update($numCin)
    {
        $session = session();
        if (!$session->get('logged_in')) {
            return redirect()->to('/login');
        }

        $db = \Config\Database::connect();
        $request = service('request');
        $actorIm = (string) $session->get('immutilisateur');
        $cleanCin = preg_replace('/\D/', '', (string) $numCin);

        $formateurActuel = $db->table('FORMATEUR')
            ->select('FORMATEUR.*, PERMANENT.IMMFORMATEUR, VACATAIRE.CODEVAC')
            ->join('PERMANENT', 'PERMANENT.NUMCINFORM = FORMATEUR.NUMCINFORM', 'left')
            ->join('VACATAIRE', 'VACATAIRE.NUMCINFORM = FORMATEUR.NUMCINFORM', 'left')
            ->where("REPLACE(FORMATEUR.NUMCINFORM, ' ', '')", $cleanCin !== '' ? $cleanCin : $numCin)
            ->get()
            ->getRowArray();

        if (!$formateurActuel) {
            return redirect()->to('/gestionnaire/formateurs')->with('error', 'Formateur introuvable.');
        }

        $cinCible         = $formateurActuel['NUMCINFORM'];
        $codeCentre       = trim((string) ($request->getPost('CODECENTRE') ?? ''));
        $nom              = trim((string) ($request->getPost('NOMFORMATEUR') ?? ''));
        $prenom           = trim((string) ($request->getPost('PRENOMFORMATEUR') ?? ''));
        $contact          = trim((string) ($request->getPost('CONTACTFORMATEUR') ?? ''));
        $adresse          = trim((string) ($request->getPost('ADRESSEFORMATEUR') ?? ''));
        $estDejaPermanent = !empty($formateurActuel['IMMFORMATEUR']);
        $typeDemande      = trim((string) ($request->getPost('TYPE_FORMATEUR') ?? ($estDejaPermanent ? 'permanent' : 'vacataire')));
        $imSaisi          = trim((string) ($request->getPost('IMMFORMATEUR') ?? ''));

        if ($estDejaPermanent && $typeDemande !== 'permanent') {
            return redirect()->back()->withInput()->with(
                'error',
                'Un formateur permanent ne peut pas être converti en vacataire.'
            );
        }

        if ($contact !== '') {
            $digitsContact = preg_replace('/\D/', '', $contact);
            if ($this->telephoneExisteDansBase($db, $contact, $digitsContact, $cinCible)) {
                return redirect()->back()->withInput()->with(
                    'error',
                    'Ce numéro de téléphone (' . $contact . ') est déjà utilisé dans la base de données par un autre utilisateur ou formateur.'
                );
            }
        }

        $cleanImFinal = '';
        if ($estDejaPermanent) {
            $cleanImFinal = preg_replace('/\D/', '', (string) $formateurActuel['IMMFORMATEUR']);
            $cleanImSaisi = preg_replace('/\D/', '', $imSaisi);
            if ($cleanImSaisi !== '' && $cleanImSaisi !== $cleanImFinal) {
                return redirect()->back()->withInput()->with(
                    'error',
                    'L\'identifiant IM d\'un formateur permanent ne peut pas être modifié.'
                );
            }
        } elseif ($typeDemande === 'permanent') {
            $cleanImFinal = preg_replace('/\D/', '', $imSaisi);
            if (strlen($cleanImFinal) !== 6) {
                return redirect()->back()->withInput()->with(
                    'error',
                    'Un identifiant IM à 6 chiffres est obligatoire pour convertir un formateur vacataire en permanent.'
                );
            }

            if (! preg_match('/^[2-7]\d{5}$/', $cleanImFinal)) {
                return redirect()->back()->withInput()->with(
                    'error',
                    'Le matricule (IM) du formateur permanent doit obligatoirement commencer par un chiffre compris entre 2 et 7.'
                );
            }

            if ($this->imExisteDansBase($db, $cleanImFinal, $cinCible)) {
                $imFormate = substr($cleanImFinal, 0, 3) . ' ' . substr($cleanImFinal, 3, 3);
                return redirect()->back()->withInput()->with(
                    'error',
                    'Cet identifiant IM (' . $imFormate . ') est déjà utilisé dans la base de données par un autre utilisateur ou formateur.'
                );
            }
        }

        $db->transStart();

        $db->table('FORMATEUR')
            ->where('NUMCINFORM', $cinCible)
            ->update([
                'CODECENTRE'       => $codeCentre,
                'NOMFORMATEUR'     => $nom,
                'PRENOMFORMATEUR'  => $prenom !== '' ? $prenom : null,
                'CONTACTFORMATEUR' => $contact !== '' ? $contact : null,
                'ADRESSEFORMATEUR' => $adresse !== '' ? $adresse : null,
            ]);

        if ($estDejaPermanent) {
            $db->table('PERMANENT')
                ->where('NUMCINFORM', $cinCible)
                ->update(['IMMFORMATEUR' => $cleanImFinal]);
        } elseif ($typeDemande === 'permanent') {
            $db->table('VACATAIRE')->where('NUMCINFORM', $cinCible)->delete();
            $db->table('PERMANENT')->insert([
                'NUMCINFORM'   => $cinCible,
                'IMMFORMATEUR' => $cleanImFinal,
            ]);
        } else {
            $existantVacataire = $db->table('VACATAIRE')
                ->where('NUMCINFORM', $cinCible)
                ->get()
                ->getRowArray();

            if (!$existantVacataire) {
                $codeVac = 'VAC-' . date('Y') . '-' . strtoupper(substr(uniqid(), -4));
                $db->table('VACATAIRE')->insert([
                    'NUMCINFORM' => $cinCible,
                    'CODEVAC'    => $codeVac,
                ]);
            }
        }

        $db->transComplete();

        if ($db->transStatus() === false) {
            return redirect()->back()->withInput()->with('error', 'Erreur lors de la mise à jour du formateur.');
        }

        $nomComplet = trim($nom . ' ' . $prenom);
        $details = [];
        if (($formateurActuel['CODECENTRE'] ?? '') !== $codeCentre) {
            $details[] = "centre {$codeCentre}";
        }
        if (($formateurActuel['NOMFORMATEUR'] ?? '') !== $nom || ($formateurActuel['PRENOMFORMATEUR'] ?? '') !== ($prenom !== '' ? $prenom : null)) {
            $details[] = "identité";
        }
        if (($formateurActuel['CONTACTFORMATEUR'] ?? '') !== ($contact !== '' ? $contact : null)) {
            $details[] = "contact";
        }
        if (($formateurActuel['ADRESSEFORMATEUR'] ?? '') !== ($adresse !== '' ? $adresse : null)) {
            $details[] = "adresse";
        }
        if (!$estDejaPermanent && $typeDemande === 'permanent') {
            $imFmt = substr($cleanImFinal, 0, 3) . ' ' . substr($cleanImFinal, 3, 3);
            $details[] = "passage en Permanent (IM : {$imFmt})";
        }

        $suffixe = !empty($details) ? ' (' . implode(', ', $details) . ')' : '';
        $this->enregistrerLog($db, $actorIm, "Modification des informations du formateur : {$cinCible} ({$nomComplet}){$suffixe}");

        return redirect()->to('/gestionnaire/formateurs')->with('success', 'Informations du formateur mises à jour avec succès.');
    }

    public function toggleStatus($numCin)
    {
        $session = session();
        if (!$session->get('logged_in')) {
            return redirect()->to('/login');
        }

        $db = \Config\Database::connect();
        $actorIm = (string) $session->get('immutilisateur');
        $cleanCin = preg_replace('/\D/', '', (string) $numCin);

        $formateur = $db->table('FORMATEUR')
            ->where("REPLACE(NUMCINFORM, ' ', '')", $cleanCin !== '' ? $cleanCin : $numCin)
            ->get()
            ->getRowArray();

        if (!$formateur) {
            return redirect()->to('/gestionnaire/formateurs')->with('error', 'Formateur introuvable.');
        }

        $nouveauStatut = (($formateur['EST_ACTIF'] ?? 1) == 1) ? 0 : 1;
        $db->table('FORMATEUR')
            ->where('NUMCINFORM', $formateur['NUMCINFORM'])
            ->update(['EST_ACTIF' => $nouveauStatut]);

        $libelleEtat = ($nouveauStatut == 1) ? 'Activation' : 'Désactivation';
        $nomComplet  = trim((string) (($formateur['NOMFORMATEUR'] ?? '') . ' ' . ($formateur['PRENOMFORMATEUR'] ?? '')));
        $cibleLog    = $nomComplet !== '' ? "{$formateur['NUMCINFORM']} ({$nomComplet})" : $formateur['NUMCINFORM'];

        $this->enregistrerLog($db, $actorIm, "{$libelleEtat} du formateur : {$cibleLog}");

        $message = ($nouveauStatut == 1)
            ? 'Formateur activé avec succès.'
            : 'Formateur désactivé avec succès.';

        return redirect()->to('/gestionnaire/formateurs')->with('success', $message);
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

    private function telephoneExisteDansBase($db, string $rawContact, string $digitsContact, ?string $excludeCin = null): bool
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
            trim($rawContact),
            $digitsContact,
            preg_replace('/^261/', '', $digitsContact),
        ]));

        foreach ($colonnes as $col) {
            $table = $col['TABLE_NAME'];
            $colonne = $col['COLUMN_NAME'];

            foreach ($variantes as $val) {
                $cleanVal = preg_replace('/\D/', '', (string) $val);
                if ($cleanVal === '') {
                    continue;
                }

                $builder = $db->table($table)
                    ->groupStart()
                        ->where($colonne, $val)
                        ->orWhere("REPLACE(REPLACE(REPLACE({$colonne}, ' ', ''), '+', ''), '-', '')", $cleanVal)
                    ->groupEnd();

                if ($excludeCin !== null && $table === 'FORMATEUR' && $db->fieldExists('NUMCINFORM', 'FORMATEUR')) {
                    $builder->where('NUMCINFORM !=', $excludeCin);
                }

                if ($builder->countAllResults() > 0) {
                    return true;
                }
            }
        }

        return false;
    }

    private function imExisteDansBase($db, string $cleanIm, ?string $excludeCin = null): bool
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
                  c.COLUMN_NAME IN ('IMMFORMATEUR', 'IMMUTILISATEUR')
                  OR c.COLUMN_NAME LIKE '%IMM%'
              )
        ", [$dbName])->getResultArray();

        foreach ($colonnes as $col) {
            $table = $col['TABLE_NAME'];
            $colonne = $col['COLUMN_NAME'];

            $builder = $db->table($table)
                ->where("REPLACE(REPLACE({$colonne}, ' ', ''), '-', '')", $cleanIm);

            if ($excludeCin !== null && $db->fieldExists('NUMCINFORM', $table)) {
                $builder->where('NUMCINFORM !=', $excludeCin);
            }

            if ($builder->countAllResults() > 0) {
                return true;
            }
        }

        return false;
    }
}