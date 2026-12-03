<?php

namespace App\Controllers\GestionnaireCentre;

use App\Controllers\BaseController;
use App\Models\UtilisateurModel;

class ClasseController extends BaseController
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

        $builder = $db->table('CLASSE');
        $builder->select('CLASSE.*, CENTRE.NOMCENTRE, PROMOTION.NOMPROM, PROMOTION.ANNEEDEBUT, PROMOTION.ANNEEFIN, SECTION.NOMSECTION');
        $builder->join('CENTRE', 'CENTRE.CODECENTRE = CLASSE.CODECENTRE', 'left');
        $builder->join('PROMOTION', 'PROMOTION.CODEPROM = CLASSE.CODEPROM', 'left');
        $builder->join('SECTION', 'SECTION.CODESECTION = CLASSE.CODESECTION', 'left');

        if ($codeCentre) {
            $builder->where('CLASSE.CODECENTRE', $codeCentre);
        }

        if ($search !== '') {
            $builder->groupStart()
                ->like('CLASSE.CODECLASSE', $search)
                ->orLike('CLASSE.NOMCLASSE', $search)
                ->orLike('PROMOTION.NOMPROM', $search)
                ->orLike('PROMOTION.ANNEEDEBUT', $search)
                ->orLike('PROMOTION.ANNEEFIN', $search)
                ->orLike('SECTION.NOMSECTION', $search)
                ->groupEnd();
        }

        $builder->orderBy('CLASSE.CODECLASSE', 'DESC');
        $classes = $builder->get()->getResultArray();

        $centre = $codeCentre
            ? $db->table('CENTRE')->where('CODECENTRE', $codeCentre)->get()->getRowArray()
            : null;

        return view('gestionnaire/gestionnaire_centre/classes/index', [
            'immutilisateur' => $session->get('immutilisateur'),
            'nom'            => $session->get('nom'),
            'prenoms'        => $session->get('prenoms'),
            'classes'        => $classes,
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

        if (!$codeCentre) {
            return redirect()->to('/centre/classes')->with('error', 'Aucun centre rattaché à votre compte.');
        }

        $db = \Config\Database::connect();
        $centre = $db->table('CENTRE')->where('CODECENTRE', $codeCentre)->get()->getRowArray();

        $promotions = $db->table('PROMOTION')
            ->orderBy('CODEPROM', 'DESC')
            ->get()
            ->getResultArray();

        $sections = $this->getSectionsDisponiblesPourCentre($db, (string) $codeCentre);
        $codeGenere = $this->genererCodeClasse($db, (string) $codeCentre);

        return view('gestionnaire/gestionnaire_centre/classes/create', [
            'immutilisateur' => $session->get('immutilisateur'),
            'nom'            => $session->get('nom'),
            'prenoms'        => $session->get('prenoms'),
            'centre'         => $centre,
            'promotions'     => $promotions,
            'sections'       => $sections,
            'codeGenere'     => $codeGenere,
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
            return redirect()->back()->withInput()->with('error', 'Aucun centre rattaché à votre compte.');
        }

        $db = \Config\Database::connect();
        $nomClasse   = trim((string) ($this->request->getPost('nomclasse') ?? ''));
        $codeProm    = trim((string) ($this->request->getPost('codeprom') ?? ''));
        $codeSection = trim((string) ($this->request->getPost('codesection') ?? ''));
        $capaciteMax = trim((string) ($this->request->getPost('capacitemax') ?? ''));

        if ($nomClasse === '' || $codeProm === '' || $codeSection === '') {
            return redirect()->back()->withInput()->with('error', 'Veuillez remplir tous les champs obligatoires.');
        }

        $sectionsAutorisees = $this->getSectionsDisponiblesPourCentre($db, (string) $codeCentre);
        $codesAutorises = array_column($sectionsAutorisees, 'CODESECTION');
        if (!in_array($codeSection, $codesAutorises, true)) {
            return redirect()->back()->withInput()->with('error', 'Cette section n\'est pas disponible pour votre centre.');
        }

        $inserted = false;
        $codeClasse = '';

        for ($tentative = 0; $tentative < 5; $tentative++) {
            $codeClasse = $this->genererCodeClasse($db, (string) $codeCentre);

            $data = [
                'CODECLASSE'  => $codeClasse,
                'CODECENTRE'  => $codeCentre,
                'CODEPROM'    => $codeProm,
                'CODESECTION' => $codeSection,
                'NOMCLASSE'   => $nomClasse,
                'CAPACITEMAX' => $capaciteMax !== '' ? (int) $capaciteMax : null,
            ];

            try {
                $db->table('CLASSE')->insert($data);
                $inserted = true;
                break;
            } catch (\Throwable $e) {
                if (str_contains($e->getMessage(), '1062') || str_contains(strtolower($e->getMessage()), 'duplicate')) {
                    continue;
                }
                throw $e;
            }
        }

        if (!$inserted) {
            return redirect()->back()->withInput()->with('error', 'Impossible de générer un code de classe unique. Veuillez réessayer.');
        }

        $this->enregistrerLog(
            $db,
            $actorIm,
            "Création de la classe : {$codeClasse} ({$nomClasse}) - Section : {$codeSection}, Promotion : {$codeProm}, Centre : {$codeCentre}"
        );

        return redirect()->to('/centre/classes')->with('success', "Classe créée avec succès (Code : {$codeClasse}).");
    }

    public function edit($code)
    {
        $session = session();
        if (!$session->get('logged_in')) {
            return redirect()->to('/login');
        }

        $db = \Config\Database::connect();
        $codeDecoded = urldecode((string) $code);
        $classe = $db->table('CLASSE')->where('CODECLASSE', $codeDecoded)->get()->getRowArray();

        if (!$classe) {
            return redirect()->to('/centre/classes')->with('error', 'Classe introuvable.');
        }

        $userModel = new UtilisateurModel();
        $currentUser = $userModel->find($session->get('immutilisateur'));
        $codeCentre = $currentUser['CODECENTRE'] ?? null;

        $centre = $codeCentre
            ? $db->table('CENTRE')->where('CODECENTRE', $codeCentre)->get()->getRowArray()
            : null;

        $promotions = $db->table('PROMOTION')->get()->getResultArray();
        $sections = $codeCentre
            ? $this->getSectionsDisponiblesPourCentre($db, (string) $codeCentre)
            : $db->table('SECTION')->get()->getResultArray();

        return view('gestionnaire/gestionnaire_centre/classes/edit', [
            'immutilisateur' => $session->get('immutilisateur'),
            'nom'            => $session->get('nom'),
            'prenoms'        => $session->get('prenoms'),
            'classe'         => $classe,
            'centre'         => $centre,
            'promotions'     => $promotions,
            'sections'       => $sections,
        ]);
    }

    public function update($code)
    {
        $session = session();
        if (!$session->get('logged_in')) {
            return redirect()->to('/login');
        }

        $db = \Config\Database::connect();
        $actorIm = (string) ($session->get('immutilisateur') ?? '');
        $codeDecoded = urldecode((string) $code);

        $nomClasse   = trim((string) ($this->request->getPost('nomclasse') ?? ''));
        $codeProm    = trim((string) ($this->request->getPost('codeprom') ?? ''));
        $codeSection = trim((string) ($this->request->getPost('codesection') ?? ''));
        $capaciteMax = trim((string) ($this->request->getPost('capacitemax') ?? ''));

        $data = [
            'NOMCLASSE'   => $nomClasse,
            'CODEPROM'    => $codeProm,
            'CODESECTION' => $codeSection,
            'CAPACITEMAX' => $capaciteMax !== '' ? (int) $capaciteMax : null,
        ];

        $db->table('CLASSE')->where('CODECLASSE', $codeDecoded)->update($data);

        $this->enregistrerLog($db, $actorIm, "Modification de la classe : {$codeDecoded}");

        return redirect()->to('/centre/classes')->with('success', 'Classe mise à jour avec succès.');
    }

    public function eleves($code)
    {
        $session = session();
        if (!$session->get('logged_in')) {
            return redirect()->to('/login');
        }

        $userModel = new UtilisateurModel();
        $currentUser = $userModel->find($session->get('immutilisateur'));
        $codeCentre = $currentUser['CODECENTRE'] ?? null;

        $db = \Config\Database::connect();
        $codeDecoded = urldecode((string) $code);

        $builderClasse = $db->table('CLASSE')
            ->select('CLASSE.*, CENTRE.NOMCENTRE, PROMOTION.NOMPROM, PROMOTION.ANNEEDEBUT, PROMOTION.ANNEEFIN, SECTION.NOMSECTION')
            ->join('CENTRE', 'CENTRE.CODECENTRE = CLASSE.CODECENTRE', 'left')
            ->join('PROMOTION', 'PROMOTION.CODEPROM = CLASSE.CODEPROM', 'left')
            ->join('SECTION', 'SECTION.CODESECTION = CLASSE.CODESECTION', 'left')
            ->where('CLASSE.CODECLASSE', $codeDecoded);

        if ($codeCentre) {
            $builderClasse->where('CLASSE.CODECENTRE', $codeCentre);
        }

        $classe = $builderClasse->get()->getRowArray();

        if (!$classe) {
            return redirect()->to('/centre/classes')->with('error', 'Classe introuvable ou non rattachée à votre centre.');
        }

        $builderEleves = $db->table('ELEVEMAITRE')->where('CODECLASSE', $codeDecoded);

        if ($db->fieldExists('NOMELEVE', 'ELEVEMAITRE')) {
            $builderEleves->orderBy('NOMELEVE', 'ASC');
            if ($db->fieldExists('PRENOMELEVE', 'ELEVEMAITRE')) {
                $builderEleves->orderBy('PRENOMELEVE', 'ASC');
            }
        } elseif ($db->fieldExists('NOM', 'ELEVEMAITRE')) {
            $builderEleves->orderBy('NOM', 'ASC');
            if ($db->fieldExists('PRENOMS', 'ELEVEMAITRE')) {
                $builderEleves->orderBy('PRENOMS', 'ASC');
            }
        }

        $eleves = $builderEleves->get()->getResultArray();

        return view('gestionnaire/gestionnaire_centre/classes/eleves', [
            'immutilisateur' => $session->get('immutilisateur'),
            'nom'            => $session->get('nom'),
            'prenoms'        => $session->get('prenoms'),
            'classe'         => $classe,
            'eleves'         => $eleves,
        ]);
    }

    private function genererCodeClasse($db, string $codeCentre): string
    {
        $prefixe = 'CL';
        $existants = $db->table('CLASSE')
            ->select('CODECLASSE')
            ->like('CODECLASSE', $prefixe, 'after')
            ->get()
            ->getResultArray();

        $maxNum = 0;
        foreach ($existants as $row) {
            $code = (string) ($row['CODECLASSE'] ?? '');
            if (str_starts_with($code, $prefixe)) {
                $suffixe = substr($code, strlen($prefixe));
                if (ctype_digit($suffixe)) {
                    $num = (int) $suffixe;
                    if ($num > $maxNum) {
                        $maxNum = $num;
                    }
                }
            }
        }

        do {
            $maxNum++;
            $codeCandidat = $prefixe . str_pad((string) $maxNum, 3, '0', STR_PAD_LEFT);
            if (strlen($codeCandidat) > 5) {
                $codeCandidat = substr($prefixe, 0, 1) . str_pad((string) $maxNum, 4, '0', STR_PAD_LEFT);
            }
            $existe = $db->table('CLASSE')
                ->where('CODECLASSE', $codeCandidat)
                ->countAllResults() > 0;
        } while ($existe);

        return substr($codeCandidat, 0, 5);
    }

    private function getSectionsDisponiblesPourCentre($db, string $codeCentre): array
    {
        $dbName = $db->getDatabase();
        $tablesAssoc = $db->query("
            SELECT DISTINCT c1.TABLE_NAME
            FROM INFORMATION_SCHEMA.COLUMNS c1
            INNER JOIN INFORMATION_SCHEMA.COLUMNS c2
                ON c1.TABLE_SCHEMA = c2.TABLE_SCHEMA
               AND c1.TABLE_NAME = c2.TABLE_NAME
            WHERE c1.TABLE_SCHEMA = ?
              AND c1.COLUMN_NAME = 'CODECENTRE'
              AND c2.COLUMN_NAME = 'CODESECTION'
              AND c1.TABLE_NAME != 'CLASSE'
        ", [$dbName])->getResultArray();

        if (!empty($tablesAssoc)) {
            $tablePivot = $tablesAssoc[0]['TABLE_NAME'];
            $builder = $db->table('SECTION')
                ->select('SECTION.*')
                ->join($tablePivot, "{$tablePivot}.CODESECTION = SECTION.CODESECTION", 'inner')
                ->where("{$tablePivot}.CODECENTRE", $codeCentre);

            if ($db->fieldExists('DISPONIBLE', $tablePivot)) {
                $builder->where("{$tablePivot}.DISPONIBLE", 1);
            } elseif ($db->fieldExists('EST_DISPONIBLE', $tablePivot)) {
                $builder->where("{$tablePivot}.EST_DISPONIBLE", 1);
            } elseif ($db->fieldExists('ACTIF', $tablePivot)) {
                $builder->where("{$tablePivot}.ACTIF", 1);
            }

            return $builder->orderBy('SECTION.NOMSECTION', 'ASC')->get()->getResultArray();
        }

        return $db->table('SECTION')->orderBy('NOMSECTION', 'ASC')->get()->getResultArray();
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