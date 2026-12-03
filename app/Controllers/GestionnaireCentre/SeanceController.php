<?php

namespace App\Controllers\GestionnaireCentre;

use App\Controllers\BaseController;
use App\Models\UtilisateurModel;
use DateTimeImmutable;

class SeanceController extends BaseController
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
        $centre = $codeCentre
            ? $db->table('CENTRE')->where('CODECENTRE', $codeCentre)->get()->getRowArray()
            : null;

        $classes = $this->getClassesDuCentre($db, $codeCentre);

        $filtreClasse = trim((string) ($this->request->getGet('classe') ?? ''));
        if ($filtreClasse === '' && !empty($classes)) {
            $filtreClasse = (string) $classes[0]['CODECLASSE'];
        }

        $weekParam = trim((string) ($this->request->getGet('week') ?? ''));
        [$monday, $sunday, $weekDays, $weekValue] = $this->resolveWeek($weekParam);

        $seancesSemaine = $this->getSeancesPeriode(
            $db,
            $codeCentre,
            $monday->format('Y-m-d'),
            $sunday->format('Y-m-d'),
            $filtreClasse
        );

        $classeSelectionnee = null;
        foreach ($classes as $c) {
            if ((string) $c['CODECLASSE'] === $filtreClasse) {
                $classeSelectionnee = $c;
                break;
            }
        }

        $codeSectionActive = $classeSelectionnee['CODESECTION'] ?? null;
        $elemconsts = $this->getElemconstsPourSection($db, $codeSectionActive);
        $formateurs = $this->getFormateursDuCentre($db, $codeCentre);

        // Suivi du volume horaire propre au centre actif pour chaque EC
        $volumesEcCentre = [];
        if ($codeCentre) {
            foreach ($elemconsts as $ec) {
                $codeEcItem = (string) ($ec['CODEEC'] ?? '');
                if ($codeEcItem !== '') {
                    $volumesEcCentre[$codeEcItem] = $this->getVolumeHoraireEcParCentre($db, (string) $codeCentre, $codeEcItem);
                }
            }
        }

        // Regroupement direct par date (Lundi -> Dimanche), sans créneaux horaires fixes
        $seancesParJour = [];
        foreach ($weekDays as $day) {
            $seancesParJour[$day['date']] = [];
        }

        foreach ($seancesSemaine as $seance) {
            $d = (string) ($seance['DATESEANCE'] ?? '');
            if (isset($seancesParJour[$d])) {
                $seancesParJour[$d][] = $seance;
            }
        }

        return view('gestionnaire/gestionnaire_centre/seances/index', [
            'immutilisateur'     => $session->get('immutilisateur'),
            'nom'                => $session->get('nom'),
            'prenoms'            => $session->get('prenoms'),
            'centre'             => $centre,
            'classes'            => $classes,
            'filtreClasse'       => $filtreClasse,
            'classeSelectionnee' => $classeSelectionnee,
            'weekValue'          => $weekValue,
            'prevWeekValue'      => $monday->modify('-7 days')->format('o-\WW'),
            'nextWeekValue'      => $monday->modify('+7 days')->format('o-\WW'),
            'currentWeekValue'   => (new DateTimeImmutable('today'))->format('o-\WW'),
            'dateDebutSemaine'   => $monday->format('Y-m-d'),
            'dateFinSemaine'     => $sunday->format('Y-m-d'),
            'weekDays'           => $weekDays,
            'seancesParJour'     => $seancesParJour,
            'seancesSemaine'     => $seancesSemaine,
            'elemconsts'         => $elemconsts,
            'formateurs'         => $formateurs,
            'volumesEcCentre'    => $volumesEcCentre,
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

        $classes = $this->getClassesDuCentre($db, $codeCentre);
        $classePreselectionnee = trim((string) ($this->request->getGet('classe') ?? ''));
        if ($classePreselectionnee === '' && !empty($classes)) {
            $classePreselectionnee = (string) $classes[0]['CODECLASSE'];
        }

        $codeSection = null;
        foreach ($classes as $c) {
            if ((string) $c['CODECLASSE'] === $classePreselectionnee) {
                $codeSection = $c['CODESECTION'] ?? null;
                break;
            }
        }

        $elemconsts = $this->getElemconstsPourSection($db, $codeSection);
        $formateurs = $this->getFormateursDuCentre($db, $codeCentre);

        return view('gestionnaire/gestionnaire_centre/seances/create', [
            'immutilisateur'        => $session->get('immutilisateur'),
            'nom'                   => $session->get('nom'),
            'prenoms'               => $session->get('prenoms'),
            'centre'                => $centre,
            'classes'               => $classes,
            'classePreselectionnee' => $classePreselectionnee,
            'datePreselectionnee'   => trim((string) ($this->request->getGet('date') ?? date('Y-m-d'))),
            'debutPreselectionnee'  => trim((string) ($this->request->getGet('debut') ?? '08:00')),
            'finPreselectionnee'    => trim((string) ($this->request->getGet('fin') ?? '10:00')),
            'elemconsts'            => $elemconsts,
            'formateurs'            => $formateurs,
        ]);
    }

    public function store()
    {
        $session = session();
        if (!$session->get('logged_in')) {
            return redirect()->to('/login');
        }

        $db = \Config\Database::connect();
        $codeClasse = trim((string) ($this->request->getPost('codeclasse') ?? ''));
        $codeEc     = trim((string) ($this->request->getPost('codeec') ?? ''));
        $numCinForm = trim((string) ($this->request->getPost('numcinform') ?? ''));
        $dateSeance = trim((string) ($this->request->getPost('dateseance') ?? ''));
        $heureDebut = $this->normalizeTime((string) ($this->request->getPost('heuredebut') ?? ''));
        $heureFin   = $this->normalizeTime((string) ($this->request->getPost('heurefin') ?? ''));
        $redirectTo = trim((string) ($this->request->getPost('redirect_to') ?? ''));

        if ($codeClasse === '' || $codeEc === '' || $numCinForm === '' || $dateSeance === '' || $heureDebut === '' || $heureFin === '') {
            return redirect()->back()->withInput()->with('error', 'Tous les champs obligatoires doivent être remplis.');
        }

        if ($heureDebut >= $heureFin) {
            return redirect()->back()->withInput()->with('error', 'L\'heure de début doit être antérieure à l\'heure de fin.');
        }

        $classeInfo = $db->table('CLASSE')
            ->select('CODECLASSE, CODECENTRE, CODESECTION')
            ->where('CODECLASSE', $codeClasse)
            ->get()
            ->getRowArray();

        if (!$classeInfo || empty($classeInfo['CODECENTRE'])) {
            return redirect()->back()->withInput()->with('error', 'Classe ou centre introuvable.');
        }

        if (!$this->isEcAutorisePourClasse($db, $codeClasse, $codeEc)) {
            return redirect()->back()->withInput()->with(
                'error',
                'Cet élément constitutif (EC) n\'est pas associé à la section de la classe sélectionnée (table SUIVRE).'
            );
        }

        $conflit = $this->findFormateurConflict($db, $numCinForm, $dateSeance, $heureDebut, $heureFin, null);
        if ($conflit !== null) {
            $conflitDebut  = substr((string) $conflit['HEUREDEBUT'], 0, 5);
            $conflitFin    = substr((string) $conflit['HEUREFIN'], 0, 5);
            $classeConflit = $conflit['NOMCLASSE'] ?? $conflit['CODECLASSE'];
            return redirect()->back()->withInput()->with(
                'error',
                "Le formateur n'est pas disponible sur ce créneau : il a déjà une séance programmée le {$dateSeance} de {$conflitDebut} à {$conflitFin} avec la classe « {$classeConflit} »."
            );
        }

        $codeCentreClasse = (string) $classeInfo['CODECENTRE'];
        $dureeSeance = $this->calculerDureeHeures($heureDebut, $heureFin);
        $volumeCentre = $this->getVolumeHoraireEcParCentre($db, $codeCentreClasse, $codeEc);

        if ($volumeCentre['total'] > 0 && $dureeSeance > $volumeCentre['restant']) {
            return redirect()->back()->withInput()->with(
                'error',
                "Volume horaire insuffisant pour l'EC « {$volumeCentre['nomec']} » dans ce centre : il reste {$volumeCentre['restant']}h sur {$volumeCentre['total']}h, alors que la séance dure {$dureeSeance}h."
            );
        }

        $db->table('SEANCE')->insert([
            'CODECLASSE' => $codeClasse,
            'CODEEC'     => $codeEc,
            'NUMCINFORM' => $numCinForm,
            'DATESEANCE' => $dateSeance,
            'HEUREDEBUT' => $heureDebut,
            'HEUREFIN'   => $heureFin,
        ]);

        $apresAjout = $this->getVolumeHoraireEcParCentre($db, $codeCentreClasse, $codeEc);

        if (function_exists('enregistrer_log')) {
            enregistrer_log(
                $session->get('immutilisateur'),
                "Planification d'une séance ({$dateSeance} {$heureDebut}-{$heureFin}, {$dureeSeance}h) pour la classe {$codeClasse} (Centre {$codeCentreClasse}), EC {$codeEc}, formateur {$numCinForm}"
            );
        }

        $target = $redirectTo !== '' ? $redirectTo : '/centre/seances?classe=' . urlencode($codeClasse);
        return redirect()->to($target)->with(
            'success',
            "Séance enregistrée ({$dureeSeance}h). Volume restant pour « {$apresAjout['nomec']} » dans ce centre : {$apresAjout['restant']}h / {$apresAjout['total']}h."
        );
    }

    public function edit($id)
    {
        $session = session();
        if (!$session->get('logged_in')) {
            return redirect()->to('/login');
        }

        $db = \Config\Database::connect();
        $numSeance = (int) $id;
        $seance = $db->table('SEANCE')->where('NUMSEANCE', $numSeance)->get()->getRowArray();

        if (!$seance) {
            return redirect()->to('/centre/seances')->with('error', 'Séance introuvable.');
        }

        $userModel = new UtilisateurModel();
        $currentUser = $userModel->find($session->get('immutilisateur'));
        $codeCentre = $currentUser['CODECENTRE'] ?? null;

        $centre = $codeCentre
            ? $db->table('CENTRE')->where('CODECENTRE', $codeCentre)->get()->getRowArray()
            : null;

        $classes = $this->getClassesDuCentre($db, $codeCentre);
        $codeSection = null;
        foreach ($classes as $c) {
            if ((string) $c['CODECLASSE'] === (string) $seance['CODECLASSE']) {
                $codeSection = $c['CODESECTION'] ?? null;
                break;
            }
        }

        $elemconsts = $this->getElemconstsPourSection($db, $codeSection);
        $formateurs = $this->getFormateursDuCentre($db, $codeCentre);

        return view('gestionnaire/gestionnaire_centre/seances/edit', [
            'immutilisateur' => $session->get('immutilisateur'),
            'nom'            => $session->get('nom'),
            'prenoms'        => $session->get('prenoms'),
            'seance'         => $seance,
            'centre'         => $centre,
            'classes'        => $classes,
            'elemconsts'     => $elemconsts,
            'formateurs'     => $formateurs,
        ]);
    }

    public function update($id)
    {
        $session = session();
        if (!$session->get('logged_in')) {
            return redirect()->to('/login');
        }

        $db = \Config\Database::connect();
        $numSeance = (int) $id;
        $existante = $db->table('SEANCE')->where('NUMSEANCE', $numSeance)->get()->getRowArray();
        if (!$existante) {
            return redirect()->to('/centre/seances')->with('error', 'Séance introuvable.');
        }

        $codeClasse = trim((string) ($this->request->getPost('codeclasse') ?? ''));
        $codeEc     = trim((string) ($this->request->getPost('codeec') ?? ''));
        $numCinForm = trim((string) ($this->request->getPost('numcinform') ?? ''));
        $dateSeance = trim((string) ($this->request->getPost('dateseance') ?? ''));
        $heureDebut = $this->normalizeTime((string) ($this->request->getPost('heuredebut') ?? ''));
        $heureFin   = $this->normalizeTime((string) ($this->request->getPost('heurefin') ?? ''));
        $redirectTo = trim((string) ($this->request->getPost('redirect_to') ?? ''));

        if ($codeClasse === '' || $codeEc === '' || $numCinForm === '' || $dateSeance === '' || $heureDebut === '' || $heureFin === '') {
            return redirect()->back()->withInput()->with('error', 'Tous les champs obligatoires doivent être remplis.');
        }

        if ($heureDebut >= $heureFin) {
            return redirect()->back()->withInput()->with('error', 'L\'heure de début doit être antérieure à l\'heure de fin.');
        }

        $classeInfo = $db->table('CLASSE')
            ->select('CODECLASSE, CODECENTRE, CODESECTION')
            ->where('CODECLASSE', $codeClasse)
            ->get()
            ->getRowArray();

        if (!$classeInfo || empty($classeInfo['CODECENTRE'])) {
            return redirect()->back()->withInput()->with('error', 'Classe ou centre introuvable.');
        }

        if (!$this->isEcAutorisePourClasse($db, $codeClasse, $codeEc)) {
            return redirect()->back()->withInput()->with(
                'error',
                'Cet élément constitutif (EC) n\'est pas associé à la section de la classe sélectionnée (table SUIVRE).'
            );
        }

        $conflit = $this->findFormateurConflict($db, $numCinForm, $dateSeance, $heureDebut, $heureFin, $numSeance);
        if ($conflit !== null) {
            $conflitDebut  = substr((string) $conflit['HEUREDEBUT'], 0, 5);
            $conflitFin    = substr((string) $conflit['HEUREFIN'], 0, 5);
            $classeConflit = $conflit['NOMCLASSE'] ?? $conflit['CODECLASSE'];
            return redirect()->back()->withInput()->with(
                'error',
                "Le formateur n'est pas disponible sur ce créneau : il a déjà une séance programmée le {$dateSeance} de {$conflitDebut} à {$conflitFin} avec la classe « {$classeConflit} »."
            );
        }

        $codeCentreClasse = (string) $classeInfo['CODECENTRE'];
        $dureeNouvelle = $this->calculerDureeHeures($heureDebut, $heureFin);
        $volumeCentre = $this->getVolumeHoraireEcParCentre($db, $codeCentreClasse, $codeEc, $numSeance);

        if ($volumeCentre['total'] > 0 && $dureeNouvelle > $volumeCentre['restant']) {
            return redirect()->back()->withInput()->with(
                'error',
                "Volume horaire insuffisant pour l'EC « {$volumeCentre['nomec']} » dans ce centre : il reste {$volumeCentre['restant']}h sur {$volumeCentre['total']}h, alors que la séance dure {$dureeNouvelle}h."
            );
        }

        $db->table('SEANCE')->where('NUMSEANCE', $numSeance)->update([
            'CODECLASSE' => $codeClasse,
            'CODEEC'     => $codeEc,
            'NUMCINFORM' => $numCinForm,
            'DATESEANCE' => $dateSeance,
            'HEUREDEBUT' => $heureDebut,
            'HEUREFIN'   => $heureFin,
        ]);

        if (function_exists('enregistrer_log')) {
            enregistrer_log($session->get('immutilisateur'), "Modification de la séance N°{$numSeance}");
        }

        $target = $redirectTo !== '' ? $redirectTo : '/centre/seances?classe=' . urlencode($codeClasse);
        return redirect()->to($target)->with('success', 'Séance mise à jour avec succès.');
    }

    public function delete($id)
    {
        $session = session();
        if (!$session->get('logged_in')) {
            return redirect()->to('/login');
        }

        $db = \Config\Database::connect();
        $numSeance = (int) $id;
        $seance = $db->table('SEANCE')->where('NUMSEANCE', $numSeance)->get()->getRowArray();

        if ($seance) {
            $codeClasse = (string) ($seance['CODECLASSE'] ?? '');
            $db->table('SEANCE')->where('NUMSEANCE', $numSeance)->delete();

            if (function_exists('enregistrer_log')) {
                enregistrer_log($session->get('immutilisateur'), "Suppression de la séance N°{$numSeance}");
            }

            $redir = $codeClasse !== '' ? '/centre/seances?classe=' . urlencode($codeClasse) : '/centre/seances';
            return redirect()->to($redir)->with('success', 'Séance supprimée avec succès.');
        }

        return redirect()->to('/centre/seances')->with('error', 'Séance introuvable.');
    }

    public function ecsByClasse(string $codeClasse)
    {
        $session = session();
        if (!$session->get('logged_in')) {
            return $this->response->setStatusCode(401)->setJSON(['error' => 'Non authentifié']);
        }

        $db = \Config\Database::connect();
        $classe = $db->table('CLASSE')->where('CODECLASSE', urldecode($codeClasse))->get()->getRowArray();
        $codeSection = $classe['CODESECTION'] ?? null;
        $ecs = $this->getElemconstsPourSection($db, $codeSection);

        return $this->response->setJSON([
            'codesection' => $codeSection,
            'elemconsts'  => $ecs,
        ]);
    }

    public function exportPdf()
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

        $classes = $this->getClassesDuCentre($db, $codeCentre);
        $filtreClasse = trim((string) ($this->request->getGet('classe') ?? ''));
        $classeSelectionnee = null;
        foreach ($classes as $c) {
            if ((string) $c['CODECLASSE'] === $filtreClasse) {
                $classeSelectionnee = $c;
                break;
            }
        }

        $weekParam = trim((string) ($this->request->getGet('week') ?? ''));
        [$monday, $sunday, $weekDays, $weekValue] = $this->resolveWeek($weekParam);

        $seances = $this->getSeancesPeriode(
            $db,
            $codeCentre,
            $monday->format('Y-m-d'),
            $sunday->format('Y-m-d'),
            $filtreClasse
        );

        $html = view('gestionnaire/gestionnaire_centre/seances/pdf_edt', [
            'centre'             => $centre,
            'classeSelectionnee' => $classeSelectionnee,
            'filtreClasse'       => $filtreClasse,
            'weekValue'          => $weekValue,
            'dateDebutSemaine'   => $monday->format('d/m/Y'),
            'dateFinSemaine'     => $sunday->format('d/m/Y'),
            'weekDays'           => $weekDays,
            'seances'            => $seances,
        ]);

        if (class_exists('\Dompdf\Dompdf')) {
            $dompdf = new \Dompdf\Dompdf();
            $dompdf->loadHtml($html);
            $dompdf->setPaper('A4', 'landscape');
            $dompdf->render();

            $filename = 'emploi-du-temps-' . ($filtreClasse !== '' ? $filtreClasse . '-' : '') . $weekValue . '.pdf';
            return $this->response
                ->setHeader('Content-Type', 'application/pdf')
                ->setHeader('Content-Disposition', 'attachment; filename="' . $filename . '"')
                ->setBody($dompdf->output());
        }

        return $this->response
            ->setHeader('Content-Type', 'text/html; charset=UTF-8')
            ->setBody($html);
    }

    private function calculerDureeHeures(string $heureDebut, string $heureFin): float
    {
        $debut = strtotime($heureDebut);
        $fin   = strtotime($heureFin);

        if ($debut === false || $fin === false || $fin <= $debut) {
            return 0.0;
        }

        return round(($fin - $debut) / 3600, 2);
    }

    private function getVolumeHoraireEcParCentre($db, string $codeCentre, string $codeEc, ?int $excludeNumSeance = null): array
    {
        $ec = $db->table('ELEMCONST')
            ->select('CODEEC, NOMEC, VOLUMEHORAIRE')
            ->where('CODEEC', $codeEc)
            ->get()
            ->getRowArray();

        $volumeTotal = (float) ($ec['VOLUMEHORAIRE'] ?? 0);

        $builder = $db->table('SEANCE')
            ->select('SEANCE.HEUREDEBUT, SEANCE.HEUREFIN')
            ->join('CLASSE', 'CLASSE.CODECLASSE = SEANCE.CODECLASSE', 'inner')
            ->where('CLASSE.CODECENTRE', $codeCentre)
            ->where('SEANCE.CODEEC', $codeEc);

        if ($excludeNumSeance !== null) {
            $builder->where('SEANCE.NUMSEANCE !=', $excludeNumSeance);
        }

        $seancesCentre = $builder->get()->getResultArray();

        $heuresConsommees = 0.0;
        foreach ($seancesCentre as $s) {
            $heuresConsommees += $this->calculerDureeHeures(
                (string) ($s['HEUREDEBUT'] ?? ''),
                (string) ($s['HEUREFIN'] ?? '')
            );
        }

        $heuresConsommees = round($heuresConsommees, 2);
        $heuresRestantes  = round(max(0.0, $volumeTotal - $heuresConsommees), 2);

        return [
            'codeec'   => $codeEc,
            'nomec'    => $ec['NOMEC'] ?? $codeEc,
            'total'    => $volumeTotal,
            'consomme' => $heuresConsommees,
            'restant'  => $heuresRestantes,
        ];
    }

    private function getClassesDuCentre($db, $codeCentre): array
    {
        $builder = $db->table('CLASSE')
            ->select('CLASSE.*, SECTION.NOMSECTION, PROMOTION.NOMPROM, PROMOTION.ANNEEDEBUT, PROMOTION.ANNEEFIN')
            ->join('SECTION', 'SECTION.CODESECTION = CLASSE.CODESECTION', 'left')
            ->join('PROMOTION', 'PROMOTION.CODEPROM = CLASSE.CODEPROM', 'left');

        if ($codeCentre) {
            $builder->where('CLASSE.CODECENTRE', $codeCentre);
        }

        return $builder->orderBy('CLASSE.NOMCLASSE', 'ASC')->get()->getResultArray();
    }

    private function getElemconstsPourSection($db, $codeSection): array
    {
        $builder = $db->table('ELEMCONST')
            ->select('ELEMCONST.*');

        if ($codeSection !== null && $codeSection !== '') {
            $builder->join('SUIVRE', 'SUIVRE.CODEEC = ELEMCONST.CODEEC', 'inner')
                ->where('SUIVRE.CODESECTION', $codeSection);
        }

        return $builder->orderBy('ELEMCONST.NOMEC', 'ASC')->get()->getResultArray();
    }

    private function isEcAutorisePourClasse($db, string $codeClasse, string $codeEc): bool
    {
        $classe = $db->table('CLASSE')->where('CODECLASSE', $codeClasse)->get()->getRowArray();
        if (!$classe || empty($classe['CODESECTION'])) {
            return false;
        }

        return $db->table('SUIVRE')
            ->where('CODESECTION', $classe['CODESECTION'])
            ->where('CODEEC', $codeEc)
            ->countAllResults() > 0;
    }

    private function getFormateursDuCentre($db, $codeCentre): array
    {
        $builder = $db->table('FORMATEUR');
        if ($codeCentre) {
            $builder->where('CODECENTRE', $codeCentre);
        }
        return $builder->orderBy('NOMFORMATEUR', 'ASC')->get()->getResultArray();
    }

    private function getSeancesPeriode($db, $codeCentre, string $dateDebut, string $dateFin, string $codeClasse = ''): array
    {
        $builder = $db->table('SEANCE')
            ->select('SEANCE.*, CLASSE.NOMCLASSE, CLASSE.CODESECTION, SECTION.NOMSECTION, ELEMCONST.NOMEC, ELEMCONST.CODEUE, FORMATEUR.NOMFORMATEUR, FORMATEUR.PRENOMFORMATEUR')
            ->join('CLASSE', 'CLASSE.CODECLASSE = SEANCE.CODECLASSE', 'inner')
            ->join('SECTION', 'SECTION.CODESECTION = CLASSE.CODESECTION', 'left')
            ->join('ELEMCONST', 'ELEMCONST.CODEEC = SEANCE.CODEEC', 'left')
            ->join('FORMATEUR', 'FORMATEUR.NUMCINFORM = SEANCE.NUMCINFORM', 'left')
            ->where('SEANCE.DATESEANCE >=', $dateDebut)
            ->where('SEANCE.DATESEANCE <=', $dateFin);

        if ($codeCentre) {
            $builder->where('CLASSE.CODECENTRE', $codeCentre);
        }

        if ($codeClasse !== '') {
            $builder->where('SEANCE.CODECLASSE', $codeClasse);
        }

        return $builder
            ->orderBy('SEANCE.DATESEANCE', 'ASC')
            ->orderBy('SEANCE.HEUREDEBUT', 'ASC')
            ->get()
            ->getResultArray();
    }

    private function findFormateurConflict($db, string $numCinForm, string $dateSeance, string $heureDebut, string $heureFin, ?int $excludeNumSeance): ?array
    {
        $builder = $db->table('SEANCE')
            ->select('SEANCE.*, CLASSE.NOMCLASSE')
            ->join('CLASSE', 'CLASSE.CODECLASSE = SEANCE.CODECLASSE', 'left')
            ->where('SEANCE.NUMCINFORM', $numCinForm)
            ->where('SEANCE.DATESEANCE', $dateSeance)
            ->where('SEANCE.HEUREDEBUT <', $heureFin)
            ->where('SEANCE.HEUREFIN >', $heureDebut);

        if ($excludeNumSeance !== null) {
            $builder->where('SEANCE.NUMSEANCE !=', $excludeNumSeance);
        }

        return $builder->get()->getRowArray() ?: null;
    }

    private function resolveWeek(string $weekParam): array
    {
        $monday = null;
        if (preg_match('/^(\d{4})-W(\d{2})$/', $weekParam, $m)) {
            $dto = (new DateTimeImmutable())->setISODate((int) $m[1], (int) $m[2], 1);
            if ($dto !== false) {
                $monday = $dto;
            }
        }

        if ($monday === null) {
            $monday = (new DateTimeImmutable('today'))->modify('monday this week');
        }

        $sunday = $monday->modify('+6 days');
        $labels = [
            1 => 'Lundi',
            2 => 'Mardi',
            3 => 'Mercredi',
            4 => 'Jeudi',
            5 => 'Vendredi',
            6 => 'Samedi',
            7 => 'Dimanche',
        ];

        $weekDays = [];
        for ($i = 0; $i < 7; $i++) {
            $dayDto = $monday->modify("+{$i} days");
            $weekDays[] = [
                'date'     => $dayDto->format('Y-m-d'),
                'label'    => $labels[$i + 1],
                'display'  => $dayDto->format('d/m/Y'),
                'is_today' => $dayDto->format('Y-m-d') === date('Y-m-d'),
            ];
        }

        return [$monday, $sunday, $weekDays, $monday->format('o-\WW')];
    }

    private function normalizeTime(string $time): string
    {
        $time = trim($time);
        if (preg_match('/^\d{2}:\d{2}$/', $time)) {
            return $time . ':00';
        }
        return $time;
    }
}