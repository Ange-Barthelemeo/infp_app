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
        if (! $session->get('logged_in')) {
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

        if ($filtreClasse === '' && ! empty($classes)) {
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

        $matricules          = array_column($eleves, 'MATRICULEELEVE');
        $codeEcs             = array_column($elemconsts, 'CODEEC');
        $notesMap            = $this->getNotesMap($db, $matricules, $codeEcs);
        $certificatsDelivres = $this->getCertificatsDelivresMap($db, $matricules);

        $eligibiliteEleves = [];
        $moyennesEleves    = [];
        $completudeEleves  = [];
        $statutsAffichage  = [];

        foreach ($eleves as &$eleve) {
            $matRaw = (string) ($eleve['MATRICULEELEVE'] ?? '');
            $matKey = $this->normaliserMatricule($matRaw);

            $aCertificat = ! empty($certificatsDelivres[$matKey])
                || ! empty($certificatsDelivres[$matRaw])
                || $this->elevePossedeCertificat($db, $matRaw);

            $certificatsDelivres[$matRaw] = $aCertificat;
            $certificatsDelivres[$matKey] = $aCertificat;

            // Un élève déjà certifié est verrouillé : plus de saisie ni de modification
            $eligibiliteEleves[$matRaw] = ! $aCertificat && $this->peutRecevoirNotes($db, $eleve);
            $eligibiliteEleves[$matKey] = $eligibiliteEleves[$matRaw];

            $eval = $this->evaluerNotesEleve($elemconsts, $notesMap[$matKey] ?? ($notesMap[$matRaw] ?? []));
            $moyennesEleves[$matRaw]   = $eval['moyenne'];
            $completudeEleves[$matRaw] = $eval['complet'];

            // Tant qu'il n'y a pas de certificat délivré, on synchronise STATUTFINAL selon les notes
            if (! $aCertificat && ! empty($elemconsts)) {
                $this->synchroniserStatutFinalEleve($db, $matRaw, $elemconsts);
                $eleve = $db->table('ELEVEMAITRE')
                    ->where("UPPER(TRIM(MATRICULEELEVE)) = " . $db->escape($matKey), null, false)
                    ->get()
                    ->getRowArray() ?? $eleve;
            }

            if ($aCertificat && ! empty($eleve['STATUTFINAL'])) {
                $statutsAffichage[$matRaw] = (string) $eleve['STATUTFINAL'];
            } elseif (! $eval['complet'] || $eval['moyenne'] === null) {
                $statutsAffichage[$matRaw] = 'En cours';
            } else {
                $statutsAffichage[$matRaw] = $this->determinerStatutFinal((float) $eval['moyenne']);
            }
        }
        unset($eleve);

        return view('responsable_centre/notes/index', [
            'immutilisateur'      => $session->get('immutilisateur'),
            'nom'                 => $session->get('nom'),
            'prenoms'             => $session->get('prenoms'),
            'centre'              => $centre,
            'classes'             => $classes,
            'filtreClasse'        => $filtreClasse,
            'classeSelectionnee'  => $classeSelectionnee,
            'elemconsts'          => $elemconsts,
            'eleves'              => $eleves,
            'notesMap'            => $notesMap,
            'eligibiliteEleves'   => $eligibiliteEleves,
            'moyennesEleves'      => $moyennesEleves,
            'completudeEleves'    => $completudeEleves,
            'statutsAffichage'    => $statutsAffichage,
            'certificatsDelivres' => $certificatsDelivres,
            'search'              => $search,
        ]);
    }

    public function saveGrid()
    {
        $session = session();
        if (! $session->get('logged_in')) {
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
        if (! $classeInfo || ($codeCentre && (string) ($classeInfo['CODECENTRE'] ?? '') !== (string) $codeCentre)) {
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
            $matNorm = $this->normaliserMatricule((string) ($er['MATRICULEELEVE'] ?? ''));
            if ($matNorm !== '') {
                $elevesByMat[$matNorm] = $er;
            }
        }

        $certificatsDelivres = $this->getCertificatsDelivresMap($db, array_keys($elevesByMat));

        if (! is_array($notesPost)) {
            return redirect()->to('/responsable/notes?classe=' . urlencode($codeClasse) . '&search=' . urlencode($search))
                ->with('error', 'Aucune note soumise.');
        }

        $enregistrees          = 0;
        $supprimees            = 0;
        $bloques               = 0;
        $verrouillesCertificat = 0;
        $statutsMaj            = 0;
        $erreurs               = [];
        $elevesTouches         = [];

        foreach ($notesPost as $matricule => $parEc) {
            $matKey = $this->normaliserMatricule((string) $matricule);
            if ($matKey === '' || ! isset($elevesByMat[$matKey]) || ! is_array($parEc)) {
                continue;
            }

            $eleve = $elevesByMat[$matKey];
            $matDb = (string) $eleve['MATRICULEELEVE'];

            // Blocage absolu : si l'élève a déjà un certificat, ni ses notes ni son statut final ne changent
            if (! empty($certificatsDelivres[$matKey]) || $this->elevePossedeCertificat($db, $matKey)) {
                foreach ($parEc as $codeEc => $rawVal) {
                    $ec = trim((string) $codeEc);
                    if (! isset($ecsAutorisesSet[$ec])) {
                        continue;
                    }

                    $valStr = str_replace(',', '.', trim((string) $rawVal));
                    $existante = $db->table('AVOIRNOTE')
                        ->where("UPPER(TRIM(MATRICULEELEVE)) = " . $db->escape($matKey), null, false)
                        ->where('CODEEC', $ec)
                        ->get()
                        ->getRowArray();

                    $ancienneNote = $existante ? round((float) $existante['VALEURNOTE'], 2) : null;
                    $nouvelleNote = ($valStr !== '' && is_numeric($valStr)) ? round((float) $valStr, 2) : null;

                    if ($ancienneNote !== $nouvelleNote || ($valStr === '' && $existante)) {
                        $verrouillesCertificat++;
                    }
                }
                continue;
            }

            $peutSaisir = $this->peutRecevoirNotes($db, $eleve);

            foreach ($parEc as $codeEc => $rawVal) {
                $ec = trim((string) $codeEc);
                if (! isset($ecsAutorisesSet[$ec])) {
                    continue;
                }

                $valStr = str_replace(',', '.', trim((string) $rawVal));

                if (! $peutSaisir) {
                    if ($valStr !== '') {
                        $bloques++;
                    }
                    continue;
                }

                $elevesTouches[$matKey] = $matDb;

                // Cellule vide : suppression de la note si existante
                if ($valStr === '') {
                    $existante = $db->table('AVOIRNOTE')
                        ->where("UPPER(TRIM(MATRICULEELEVE)) = " . $db->escape($matKey), null, false)
                        ->where('CODEEC', $ec)
                        ->get()
                        ->getRowArray();

                    if ($existante) {
                        $db->table('AVOIRNOTE')
                            ->where("UPPER(TRIM(MATRICULEELEVE)) = " . $db->escape($matKey), null, false)
                            ->where('CODEEC', $ec)
                            ->delete();
                        $supprimees++;
                    }
                    continue;
                }

                if (! is_numeric($valStr)) {
                    $erreurs[] = "Note invalide pour l'élève {$matDb} ({$ec}).";
                    continue;
                }

                $noteNum = (float) $valStr;
                if ($noteNum < 0 || $noteNum > 20) {
                    $erreurs[] = "Note hors limites [0-20] pour l'élève {$matDb} ({$ec}) : {$noteNum}.";
                    continue;
                }

                $noteArrondie = round($noteNum, 2);
                $existe = $db->table('AVOIRNOTE')
                    ->where("UPPER(TRIM(MATRICULEELEVE)) = " . $db->escape($matKey), null, false)
                    ->where('CODEEC', $ec)
                    ->get()
                    ->getRowArray();

                if ($existe) {
                    if ((float) $existe['VALEURNOTE'] !== $noteArrondie) {
                        $db->table('AVOIRNOTE')
                            ->where("UPPER(TRIM(MATRICULEELEVE)) = " . $db->escape($matKey), null, false)
                            ->where('CODEEC', $ec)
                            ->update(['VALEURNOTE' => $noteArrondie]);
                        $enregistrees++;
                    }
                } else {
                    $db->table('AVOIRNOTE')->insert([
                        'MATRICULEELEVE' => $matDb,
                        'CODEEC'         => $ec,
                        'VALEURNOTE'     => $noteArrondie,
                    ]);
                    $enregistrees++;
                }
            }
        }

        // Recalcul automatique du statut final uniquement pour les élèves non certifiés
        foreach ($elevesTouches as $matKey => $matDb) {
            if (! empty($certificatsDelivres[$matKey]) || $this->elevePossedeCertificat($db, $matKey)) {
                continue;
            }
            if ($this->synchroniserStatutFinalEleve($db, $matDb, $elemconsts)) {
                $statutsMaj++;
            }
        }

        if (function_exists('enregistrer_log')) {
            enregistrer_log(
                $session->get('immutilisateur'),
                "Saisie grille des notes classe {$codeClasse} ({$enregistrees} enregistrée(s), {$supprimees} effacée(s), {$statutsMaj} statut(s) mis à jour, {$verrouillesCertificat} modification(s) bloquée(s) car certifié)"
            );
        }

        $redirectUrl = '/responsable/notes?classe=' . urlencode($codeClasse);
        if ($search !== '') {
            $redirectUrl .= '&search=' . urlencode($search);
        }

        if (! empty($erreurs)) {
            return redirect()->to($redirectUrl)->with('error', implode(' ', $erreurs));
        }

        if ($verrouillesCertificat > 0 && $enregistrees === 0 && $supprimees === 0) {
            return redirect()->to($redirectUrl)->with(
                'error',
                "Verrouillage actif : {$verrouillesCertificat} modification(s) refusée(s) car le certificat de l'élève est déjà délivré (notes et statut figés)."
            );
        }

        $msg = "Grille enregistrée ({$enregistrees} note(s) mise(s) à jour";
        if ($supprimees > 0) {
            $msg .= ", {$supprimees} effacée(s)";
        }
        if ($statutsMaj > 0) {
            $msg .= ", {$statutsMaj} statut(s) de résultat calculé(s) automatiquement";
        }
        $msg .= ").";

        if ($verrouillesCertificat > 0) {
            $msg .= " {$verrouillesCertificat} modification(s) ignorée(s) pour élève(s) déjà certifié(s).";
        }
        if ($bloques > 0) {
            $msg .= " {$bloques} saisie(s) ignorée(s) pour élève(s) non éligible(s).";
        }

        return redirect()->to($redirectUrl)->with('success', $msg);
    }

    public function admis()
    {
        $session = session();
        if (! $session->get('logged_in')) {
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

    private function normaliserMatricule(string $matricule): string
    {
        return strtoupper(trim($matricule));
    }

    private function elevePossedeCertificat($db, string $matricule): bool
    {
        $matKey = $this->normaliserMatricule($matricule);
        if ($matKey === '') {
            return false;
        }

        try {
            return $db->table('CERTIFICAT')
                ->where("UPPER(TRIM(MATRICULEELEVE)) = " . $db->escape($matKey), null, false)
                ->countAllResults() > 0;
        } catch (\Throwable $e) {
            return false;
        }
    }

    private function getCertificatsDelivresMap($db, array $matricules): array
    {
        if (empty($matricules)) {
            return [];
        }

        $matsVariantes = [];
        foreach ($matricules as $m) {
            $raw = trim((string) $m);
            if ($raw !== '') {
                $matsVariantes[$raw] = true;
                $matsVariantes[strtoupper($raw)] = true;
                $matsVariantes[strtolower($raw)] = true;
            }
        }

        if (empty($matsVariantes)) {
            return [];
        }

        try {
            $rows = $db->table('CERTIFICAT')
                ->select('MATRICULEELEVE')
                ->whereIn('MATRICULEELEVE', array_keys($matsVariantes))
                ->get()
                ->getResultArray();
        } catch (\Throwable $e) {
            return [];
        }

        $map = [];
        foreach ($rows as $r) {
            $matRaw = trim((string) ($r['MATRICULEELEVE'] ?? ''));
            if ($matRaw !== '') {
                $map[$matRaw] = true;
                $map[strtoupper($matRaw)] = true;
            }
        }

        return $map;
    }

    private function peutRecevoirNotes($db, array $eleve): bool
    {
        $matKey = $this->normaliserMatricule((string) ($eleve['MATRICULEELEVE'] ?? ''));
        if ($matKey !== '' && $this->elevePossedeCertificat($db, $matKey)) {
            return false;
        }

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
            if ($codeEc === '' || ! isset($notesEleve[$codeEc]) || $notesEleve[$codeEc] === null || $notesEleve[$codeEc] === '') {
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
        $matKey = $this->normaliserMatricule($matricule);

        // Verrouillage : ne jamais modifier STATUTFINAL si un certificat est déjà délivré
        if ($this->elevePossedeCertificat($db, $matKey)) {
            return false;
        }

        $eleve = $db->table('ELEVEMAITRE')
            ->where("UPPER(TRIM(MATRICULEELEVE)) = " . $db->escape($matKey), null, false)
            ->get()
            ->getRowArray();

        if (! $eleve || empty($elemconsts)) {
            return false;
        }

        $codeEcs  = array_column($elemconsts, 'CODEEC');
        $notesMap = $this->getNotesMap($db, [$matricule], $codeEcs);
        $eval     = $this->evaluerNotesEleve($elemconsts, $notesMap[$matKey] ?? ($notesMap[$matricule] ?? []));

        if (! $eval['complet'] || $eval['moyenne'] === null) {
            if (($eleve['STATUTFINAL'] ?? '') !== 'En cours') {
                $db->table('ELEVEMAITRE')
                    ->where("UPPER(TRIM(MATRICULEELEVE)) = " . $db->escape($matKey), null, false)
                    ->update(['STATUTFINAL' => 'En cours']);
                return true;
            }
            return false;
        }

        $nouveauStatut = $this->determinerStatutFinal((float) $eval['moyenne']);
        if (($eleve['STATUTFINAL'] ?? '') !== $nouveauStatut) {
            $db->table('ELEVEMAITRE')
                ->where("UPPER(TRIM(MATRICULEELEVE)) = " . $db->escape($matKey), null, false)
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

        $matsVariantes = [];
        foreach ($matricules as $m) {
            $raw = trim((string) $m);
            if ($raw !== '') {
                $matsVariantes[$raw] = true;
                $matsVariantes[strtoupper($raw)] = true;
                $matsVariantes[strtolower($raw)] = true;
            }
        }

        if (empty($matsVariantes)) {
            return [];
        }

        $rows = $db->table('AVOIRNOTE')
            ->select('MATRICULEELEVE, CODEEC, VALEURNOTE')
            ->whereIn('MATRICULEELEVE', array_keys($matsVariantes))
            ->whereIn('CODEEC', $codeEcs)
            ->get()
            ->getResultArray();

        $map = [];
        foreach ($rows as $r) {
            $matRaw = trim((string) $r['MATRICULEELEVE']);
            $matKey = $this->normaliserMatricule($matRaw);
            $ec     = (string) $r['CODEEC'];
            $map[$matKey][$ec] = $r['VALEURNOTE'];
            $map[$matRaw][$ec] = $r['VALEURNOTE'];
        }

        return $map;
    }
}