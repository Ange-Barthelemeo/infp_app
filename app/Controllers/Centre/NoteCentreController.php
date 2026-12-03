<?php

namespace App\Controllers\Centre;

use App\Controllers\BaseController;
use App\Models\UtilisateurModel;

class NoteCentreController extends BaseController
{
    private const SEUIL_ADMISSION = 10.0;

    public function index()
    {
        $session = session();
        if (!$session->get('logged_in')) {
            return redirect()->to('/login');
        }

        $userModel   = new UtilisateurModel();
        $currentUser = $userModel->find($session->get('immutilisateur'));
        $codeCentre  = $currentUser['CODECENTRE'] ?? null;

        $db           = \Config\Database::connect();
        $search       = trim((string) ($this->request->getGet('search') ?? ''));
        $filtreClasse = trim((string) ($this->request->getGet('classe') ?? ''));

        $centre = $codeCentre
            ? $db->table('CENTRE')->where('CODECENTRE', $codeCentre)->get()->getRowArray()
            : null;

        $classes = $this->getClassesDuCentre($db, $codeCentre);

        if ($filtreClasse === '' && !empty($classes)) {
            $filtreClasse = (string) $classes[0]['CODECLASSE'];
        }

        $classeSelectionnee = null;
        foreach ($classes as $c) {
            if ((string) $c['CODECLASSE'] === $filtreClasse) {
                $classeSelectionnee = $c;
                break;
            }
        }

        $codeSection = $classeSelectionnee['CODESECTION'] ?? null;
        $elemconsts  = $this->getElemconstsPourSection($db, $codeSection);
        $eleves      = $this->getElevesDeLaClasse($db, $codeCentre, $filtreClasse, $search);

        $matricules = array_column($eleves, 'MATRICULEELEVE');
        $codeEcs    = array_column($elemconsts, 'CODEEC');
        $notesMap   = $this->getNotesMap($db, $matricules, $codeEcs);

        $eligibiliteEleves = [];
        $moyennesEleves    = [];
        $completudeEleves    = [];

        foreach ($eleves as $eleve) {
            $mat = (string) $eleve['MATRICULEELEVE'];
            $eligibiliteEleves[$mat] = $this->peutRecevoirNotes($db, $eleve);
            $eval = $this->evaluerNotesEleve($elemconsts, $notesMap[$mat] ?? []);
            $moyennesEleves[$mat] = $eval['moyenne'];
            $completudeEleves[$mat] = $eval['complet'];
        }

        return view('responsable_centre/notes/index', [
            'immutilisateur'     => $session->get('immutilisateur'),
            'nom'                => $session->get('nom'),
            'prenoms'            => $session->get('prenoms'),
            'centre'             => $centre,
            'classes'            => $classes,
            'filtreClasse'       => $filtreClasse,
            'classeSelectionnee' => $classeSelectionnee,
            'elemconsts'         => $elemconsts,
            'eleves'             => $eleves,
            'notesMap'           => $notesMap,
            'eligibiliteEleves'  => $eligibiliteEleves,
            'moyennesEleves'     => $moyennesEleves,
            'completudeEleves'     => $completudeEleves,
            'search'             => $search,
        ]);
    }

    public function saveGrid()
    {
        $session = session();
        if (!$session->get('logged_in')) {
            return redirect()->to('/login');
        }

        $userModel   = new UtilisateurModel();
        $currentUser = $userModel->find($session->get('immutilisateur'));
        $codeCentre  = $currentUser['CODECENTRE'] ?? null;

        $db         = \Config\Database::connect();
        $codeClasse = trim((string) ($this->request->getPost('codeclasse') ?? ''));
        $search     = trim((string) ($this->request->getPost('search') ?? ''));
        $notesPost  = $this->request->getPost('notes');

        if ($codeClasse === '') {
            return redirect()->back()->withInput()->with('error', 'Veuillez sélectionner une classe.');
        }

        $classeInfo = $db->table('CLASSE')->where('CODECLASSE', $codeClasse)->get()->getRowArray();
        if (!$classeInfo || ($codeCentre && (string) ($classeInfo['CODECENTRE'] ?? '') !== (string) $codeCentre)) {
            return redirect()->to('/responsable/notes')->with('error', 'Classe introuvable ou hors de votre centre.');
        }

        $elemconsts      = $this->getElemconstsPourSection($db, $classeInfo['CODESECTION'] ?? null);
        $ecsAutorisesSet = array_flip(array_column($elemconsts, 'CODEEC'));

        $elevesRows = $db->table('ELEVEMAITRE')
            ->where('CODECLASSE', $codeClasse)
            ->get()
            ->getResultArray();

        $elevesByMat = [];
        foreach ($elevesRows as $er) {
            $elevesByMat[(string) $er['MATRICULEELEVE']] = $er;
        }

        if (!is_array($notesPost)) {
            return redirect()->to('/responsable/notes?classe=' . urlencode($codeClasse) . '&search=' . urlencode($search))
                ->with('error', 'Aucune note soumise.');
        }

        $enregistrees = 0;
        $supprimees   = 0;
        $bloques      = 0;
        $statutsMaj   = 0;
        $erreurs      = [];
        $elevesTouches = [];

        foreach ($notesPost as $matricule => $parEc) {
            $mat = trim((string) $matricule);
            if (!isset($elevesByMat[$mat]) || !is_array($parEc)) {
                continue;
            }

            $eleve      = $elevesByMat[$mat];
            $peutSaisir = $this->peutRecevoirNotes($db, $eleve);

            foreach ($parEc as $codeEc => $rawVal) {
                $ec = trim((string) $codeEc);
                if (!isset($ecsAutorisesSet[$ec])) {
                    continue;
                }

                $valStr = str_replace(',', '.', trim((string) $rawVal));

                if (!$peutSaisir) {
                    if ($valStr !== '') {
                        $bloques++;
                    }
                    continue;
                }

                $elevesTouches[$mat] = true;

                // Cellule vide : suppression de la note si existante
                if ($valStr === '') {
                    $existante = $db->table('AVOIRNOTE')
                        ->where(['MATRICULEELEVE' => $mat, 'CODEEC' => $ec])
                        ->get()
                        ->getRowArray();

                    if ($existante) {
                        $db->table('AVOIRNOTE')
                            ->where(['MATRICULEELEVE' => $mat, 'CODEEC' => $ec])
                            ->delete();
                        $supprimees++;
                    }
                    continue;
                }

                if (!is_numeric($valStr)) {
                    $erreurs[] = "Note invalide pour l'élève {$mat} ({$ec}).";
                    continue;
                }

                $noteNum = (float) $valStr;
                if ($noteNum < 0 || $noteNum > 20) {
                    $erreurs[] = "Note hors limites [0-20] pour l'élève {$mat} ({$ec}) : {$noteNum}.";
                    continue;
                }

                $noteArrondie = round($noteNum, 2);
                $existe = $db->table('AVOIRNOTE')
                    ->where(['MATRICULEELEVE' => $mat, 'CODEEC' => $ec])
                    ->get()
                    ->getRowArray();

                if ($existe) {
                    if ((float) $existe['VALEURNOTE'] !== $noteArrondie) {
                        $db->table('AVOIRNOTE')
                            ->where(['MATRICULEELEVE' => $mat, 'CODEEC' => $ec])
                            ->update(['VALEURNOTE' => $noteArrondie]);
                        $enregistrees++;
                    }
                } else {
                    $db->table('AVOIRNOTE')->insert([
                        'MATRICULEELEVE' => $mat,
                        'CODEEC'         => $ec,
                        'VALEURNOTE'     => $noteArrondie,
                    ]);
                    $enregistrees++;
                }
            }
        }

        // Recalcul automatique du statut final uniquement si toutes les notes des EC sont saisies
        foreach (array_keys($elevesTouches) as $mat) {
            if ($this->synchroniserStatutFinalEleve($db, $mat, $elemconsts)) {
                $statutsMaj++;
            }
        }

        if (function_exists('enregistrer_log')) {
            enregistrer_log(
                $session->get('immutilisateur'),
                "Saisie grille des notes classe {$codeClasse} ({$enregistrees} enregistrée(s), {$supprimees} effacée(s), {$statutsMaj} statut(s) mis à jour)"
            );
        }

        $redirectUrl = '/responsable/notes?classe=' . urlencode($codeClasse);
        if ($search !== '') {
            $redirectUrl .= '&search=' . urlencode($search);
        }

        if (!empty($erreurs)) {
            return redirect()->to($redirectUrl)->with('error', implode(' ', $erreurs));
        }

        $msg = "Grille enregistrée ({$enregistrees} note(s) mise(s) à jour";
        if ($supprimees > 0) {
            $msg .= ", {$supprimees} effacée(s)";
        }
        if ($statutsMaj > 0) {
            $msg .= ", {$statutsMaj} statut(s) de résultat calculé(s) automatiquement";
        }
        $msg .= ").";

        if ($bloques > 0) {
            $msg .= " {$bloques} saisie(s) ignorée(s) pour élève(s) non éligible(s).";
        }

        return redirect()->to($redirectUrl)->with('success', $msg);
    }

    public function admis()
    {
        $session = session();
        if (!$session->get('logged_in')) {
            return redirect()->to('/login');
        }

        $userModel   = new UtilisateurModel();
        $currentUser = $userModel->find($session->get('immutilisateur'));
        $codeCentre  = $currentUser['CODECENTRE'] ?? null;

        $db           = \Config\Database::connect();
        $search       = trim((string) ($this->request->getGet('search') ?? ''));
        $filtreStatut = trim((string) ($this->request->getGet('statut') ?? ''));
        $filtreClasse = trim((string) ($this->request->getGet('classe') ?? ''));

        $builder = $db->table('ELEVEMAITRE');
        $builder->select('ELEVEMAITRE.*, CLASSE.NOMCLASSE, CENTRE.NOMCENTRE');
        $builder->join('CLASSE', 'CLASSE.CODECLASSE = ELEVEMAITRE.CODECLASSE');
        $builder->join('CENTRE', 'CENTRE.CODECENTRE = CLASSE.CODECENTRE');

        if ($codeCentre) {
            $builder->where('CLASSE.CODECENTRE', $codeCentre);
        }

        if ($filtreStatut !== '') {
            $builder->where('ELEVEMAITRE.STATUTFINAL', $filtreStatut);
        }

        if ($filtreClasse !== '') {
            $builder->where('ELEVEMAITRE.CODECLASSE', $filtreClasse);
        }

        if ($search !== '') {
            $builder->groupStart()
                ->like('ELEVEMAITRE.MATRICULEELEVE', $search)
                ->orLike('ELEVEMAITRE.NOMELEVE', $search)
                ->orLike('ELEVEMAITRE.PRENOMELEVE', $search)
                ->orLike('ELEVEMAITRE.NUMCINELEVE', $search)
                ->groupEnd();
        }

        $builder->orderBy('ELEVEMAITRE.NOMELEVE', 'ASC');
        $eleves = $builder->get()->getResultArray();

        $centre = $codeCentre
            ? $db->table('CENTRE')->where('CODECENTRE', $codeCentre)->get()->getRowArray()
            : null;

        $classes = $this->getClassesDuCentre($db, $codeCentre);

        return view('responsable_centre/notes/admis', [
            'immutilisateur' => $session->get('immutilisateur'),
            'nom'            => $session->get('nom'),
            'prenoms'        => $session->get('prenoms'),
            'eleves'         => $eleves,
            'centre'         => $centre,
            'classes'        => $classes,
            'search'         => $search,
            'filtreStatut'   => $filtreStatut,
            'filtreClasse'   => $filtreClasse,
        ]);
    }

    private function peutRecevoirNotes($db, array $eleve): bool
    {
        if ($db->fieldExists('ACTIF', 'ELEVEMAITRE')) {
            $actifVal = $eleve['ACTIF'] ?? 1;
            if ((int) $actifVal !== 1) {
                return false;
            }
        }

        $statutExamen = trim((string) ($eleve['STATUTEXAMEN'] ?? ''));
        return $statutExamen === '1' || strcasecmp($statutExamen, 'Autorisé') === 0;
    }

    private function getCoefficientEc(array $ec): float
    {
        foreach (['COEFFICIENT', 'COEFF', 'COEF', 'POIDS'] as $col) {
            if (isset($ec[$col]) && is_numeric($ec[$col]) && (float) $ec[$col] > 0) {
                return (float) $ec[$col];
            }
        }
        return 1.0;
    }

    private function evaluerNotesEleve(array $elemconsts, array $notesEleve): array
    {
        if (empty($elemconsts)) {
            return [
                'complet' => false,
                'moyenne' => null,
            ];
        }

        $sommePonderee = 0.0;
        $sommeCoeffs   = 0.0;

        foreach ($elemconsts as $ec) {
            $codeEc = (string) ($ec['CODEEC'] ?? '');
            if ($codeEc === '' || !isset($notesEleve[$codeEc]) || $notesEleve[$codeEc] === null || $notesEleve[$codeEc] === '') {
                return [
                    'complet' => false,
                    'moyenne' => null,
                ];
            }

            $note  = (float) $notesEleve[$codeEc];
            $coeff = $this->getCoefficientEc($ec);
            $sommePonderee += ($note * $coeff);
            $sommeCoeffs   += $coeff;
        }

        $moyenne = $sommeCoeffs > 0 ? round($sommePonderee / $sommeCoeffs, 2) : null;

        return [
            'complet' => true,
            'moyenne' => $moyenne,
        ];
    }

    private function determinerStatutFinal(float $moyenne): string
    {
        return $moyenne >= self::SEUIL_ADMISSION ? 'Admis' : 'Non Admis';
    }

    private function synchroniserStatutFinalEleve($db, string $matricule, array $elemconsts): bool
    {
        $eleve = $db->table('ELEVEMAITRE')
            ->where('MATRICULEELEVE', $matricule)
            ->get()
            ->getRowArray();

        if (!$eleve || empty($elemconsts)) {
            return false;
        }

        $codeEcs  = array_column($elemconsts, 'CODEEC');
        $notesMap = $this->getNotesMap($db, [$matricule], $codeEcs);
        $eval     = $this->evaluerNotesEleve($elemconsts, $notesMap[$matricule] ?? []);

        if (!$eval['complet'] || $eval['moyenne'] === null) {
            if (($eleve['STATUTFINAL'] ?? '') !== 'En cours') {
                $db->table('ELEVEMAITRE')
                    ->where('MATRICULEELEVE', $matricule)
                    ->update(['STATUTFINAL' => 'En cours']);
                return true;
            }
            return false;
        }

        $nouveauStatut = $this->determinerStatutFinal((float) $eval['moyenne']);
        if (($eleve['STATUTFINAL'] ?? '') !== $nouveauStatut) {
            $db->table('ELEVEMAITRE')
                ->where('MATRICULEELEVE', $matricule)
                ->update(['STATUTFINAL' => $nouveauStatut]);
            return true;
        }

        return false;
    }

    private function getClassesDuCentre($db, $codeCentre): array
    {
        $builder = $db->table('CLASSE')
            ->select('CLASSE.*, SECTION.NOMSECTION')
            ->join('SECTION', 'SECTION.CODESECTION = CLASSE.CODESECTION', 'left');

        if ($codeCentre) {
            $builder->where('CLASSE.CODECENTRE', $codeCentre);
        }

        return $builder->orderBy('CLASSE.NOMCLASSE', 'ASC')->get()->getResultArray();
    }

    private function getElemconstsPourSection($db, $codeSection): array
    {
        if ($codeSection === null || $codeSection === '') {
            return [];
        }

        return $db->table('ELEMCONST')
            ->select('ELEMCONST.*')
            ->join('SUIVRE', 'SUIVRE.CODEEC = ELEMCONST.CODEEC', 'inner')
            ->where('SUIVRE.CODESECTION', $codeSection)
            ->orderBy('ELEMCONST.NOMEC', 'ASC')
            ->get()
            ->getResultArray();
    }

    private function getElevesDeLaClasse($db, $codeCentre, string $codeClasse, string $search = ''): array
    {
        if ($codeClasse === '') {
            return [];
        }

        $builder = $db->table('ELEVEMAITRE')
            ->select('ELEVEMAITRE.*')
            ->join('CLASSE', 'CLASSE.CODECLASSE = ELEVEMAITRE.CODECLASSE', 'inner')
            ->where('ELEVEMAITRE.CODECLASSE', $codeClasse);

        if ($codeCentre) {
            $builder->where('CLASSE.CODECENTRE', $codeCentre);
        }

        if ($search !== '') {
            $builder->groupStart()
                ->like('ELEVEMAITRE.MATRICULEELEVE', $search)
                ->orLike('ELEVEMAITRE.NOMELEVE', $search)
                ->orLike('ELEVEMAITRE.PRENOMELEVE', $search)
                ->groupEnd();
        }

        return $builder
            ->orderBy('ELEVEMAITRE.NOMELEVE', 'ASC')
            ->orderBy('ELEVEMAITRE.PRENOMELEVE', 'ASC')
            ->get()
            ->getResultArray();
    }

    private function getNotesMap($db, array $matricules, array $codeEcs): array
    {
        if (empty($matricules) || empty($codeEcs)) {
            return [];
        }

        $rows = $db->table('AVOIRNOTE')
            ->select('MATRICULEELEVE, CODEEC, VALEURNOTE')
            ->whereIn('MATRICULEELEVE', $matricules)
            ->whereIn('CODEEC', $codeEcs)
            ->get()
            ->getResultArray();

        $map = [];
        foreach ($rows as $r) {
            $mat = (string) $r['MATRICULEELEVE'];
            $ec  = (string) $r['CODEEC'];
            $map[$mat][$ec] = $r['VALEURNOTE'];
        }

        return $map;
    }
}