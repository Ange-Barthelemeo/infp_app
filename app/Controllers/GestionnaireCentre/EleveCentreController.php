<?php

namespace App\Controllers\GestionnaireCentre;

use App\Controllers\BaseController;
use App\Models\UtilisateurModel;

class EleveCentreController extends BaseController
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
        $sectionFilter = trim((string) ($this->request->getGet('section') ?? ''));

        $builder = $db->table('ELEVEMAITRE');
        $builder->select('ELEVEMAITRE.*, CLASSE.NOMCLASSE, CLASSE.CODESECTION, SECTION.NOMSECTION, CENTRE.NOMCENTRE');
        $builder->join('CLASSE', 'CLASSE.CODECLASSE = ELEVEMAITRE.CODECLASSE', 'left');
        $builder->join('SECTION', 'SECTION.CODESECTION = CLASSE.CODESECTION', 'left');
        $builder->join('CENTRE', 'CENTRE.CODECENTRE = CLASSE.CODECENTRE', 'left');

        if ($codeCentre) {
            $builder->where('CLASSE.CODECENTRE', $codeCentre);
        }

        if ($sectionFilter !== '') {
            $builder->where('CLASSE.CODESECTION', $sectionFilter);
        }

        if ($search !== '') {
            $cleanSearch = preg_replace('/\s+/', '', $search);
            $builder->groupStart()
                ->like('ELEVEMAITRE.MATRICULEELEVE', $search)
                ->orLike('ELEVEMAITRE.NOMELEVE', $search)
                ->orLike('ELEVEMAITRE.PRENOMELEVE', $search)
                ->orLike('ELEVEMAITRE.NUMCINELEVE', $cleanSearch)
                ->orLike('ELEVEMAITRE.TELEPHONEELEVE', $search)
                ->orLike('ELEVEMAITRE.ADRESSEELEVE', $search)
                ->orLike('ELEVEMAITRE.LIEUNAISSANCE', $search)
                ->orLike('CLASSE.NOMCLASSE', $search)
                ->orLike('SECTION.NOMSECTION', $search)
                ->orLike("CONCAT(ELEVEMAITRE.NOMELEVE, ' ', ELEVEMAITRE.PRENOMELEVE)", $search)
                ->orLike("CONCAT(ELEVEMAITRE.PRENOMELEVE, ' ', ELEVEMAITRE.NOMELEVE)", $search)
                ->groupEnd();
        }

        $builder->orderBy('ELEVEMAITRE.MATRICULEELEVE', 'DESC');
        $eleves = $builder->get()->getResultArray();

        $sections = $db->table('SECTION')->orderBy('NOMSECTION', 'ASC')->get()->getResultArray();

        $centre = $codeCentre
            ? $db->table('CENTRE')->where('CODECENTRE', $codeCentre)->get()->getRowArray()
            : null;

        return view('gestionnaire/gestionnaire_centre/eleves/index', [
            'immutilisateur' => $session->get('immutilisateur'),
            'nom'            => $session->get('nom'),
            'prenoms'        => $session->get('prenoms'),
            'eleves'         => $eleves,
            'sections'       => $sections,
            'sectionFilter'  => $sectionFilter,
            'centre'         => $centre,
            'search'         => $search,
        ]);
    }

    public function notes($matricule)
    {
        $session = session();
        if (!$session->get('logged_in')) {
            return redirect()->to('/login');
        }

        $userModel = new UtilisateurModel();
        $currentUser = $userModel->find($session->get('immutilisateur'));
        $codeCentre = $currentUser['CODECENTRE'] ?? null;

        $db = \Config\Database::connect();
        $matDecoded = urldecode((string) $matricule);

        $builder = $db->table('ELEVEMAITRE');
        $builder->select('ELEVEMAITRE.*, CLASSE.NOMCLASSE, CLASSE.CODESECTION, SECTION.NOMSECTION, CENTRE.NOMCENTRE');
        $builder->join('CLASSE', 'CLASSE.CODECLASSE = ELEVEMAITRE.CODECLASSE', 'left');
        $builder->join('SECTION', 'SECTION.CODESECTION = CLASSE.CODESECTION', 'left');
        $builder->join('CENTRE', 'CENTRE.CODECENTRE = CLASSE.CODECENTRE', 'left');
        $builder->where('ELEVEMAITRE.MATRICULEELEVE', $matDecoded);

        if ($codeCentre) {
            $builder->where('CLASSE.CODECENTRE', $codeCentre);
        }

        $eleve = $builder->get()->getRowArray();
        if (!$eleve) {
            return redirect()->to('/centre/eleves')->with('error', 'Élève-maître introuvable dans votre centre.');
        }

        $codeSection = $eleve['CODESECTION'] ?? null;
        $ecs = [];
        if (!empty($codeSection)) {
            $ecs = $db->table('ELEMCONST')
                ->select('ELEMCONST.*')
                ->join('SUIVRE', 'SUIVRE.CODEEC = ELEMCONST.CODEEC', 'inner')
                ->where('SUIVRE.CODESECTION', $codeSection)
                ->orderBy('ELEMCONST.NOMEC', 'ASC')
                ->get()
                ->getResultArray();
        }

        $notesRows = $db->table('AVOIRNOTE')
            ->select('CODEEC, VALEURNOTE')
            ->where('MATRICULEELEVE', $matDecoded)
            ->get()
            ->getResultArray();

        $notesParEc = [];
        foreach ($notesRows as $nr) {
            $notesParEc[(string) $nr['CODEEC']] = $nr['VALEURNOTE'];
        }

        $lignesResultats = [];
        $toutesNotesSaisies = !empty($ecs);
        $sommePonderee = 0.0;
        $sommeCoeffs = 0.0;
        $nbNotesSaisies = 0;

        foreach ($ecs as $ec) {
            $codeEc = (string) ($ec['CODEEC'] ?? '');
            $nomEc = (string) ($ec['NOMEC'] ?? $codeEc);

            $coeff = 1.0;
            foreach (['COEFFICIENT', 'COEFF', 'COEF', 'POIDS'] as $colCoeff) {
                if (isset($ec[$colCoeff]) && is_numeric($ec[$colCoeff]) && (float) $ec[$colCoeff] > 0) {
                    $coeff = (float) $ec[$colCoeff];
                    break;
                }
            }

            $hasNote = isset($notesParEc[$codeEc]) && $notesParEc[$codeEc] !== null && $notesParEc[$codeEc] !== '';
            $noteVal = $hasNote ? round((float) $notesParEc[$codeEc], 2) : null;

            if ($hasNote) {
                $nbNotesSaisies++;
                $sommePonderee += ($noteVal * $coeff);
                $sommeCoeffs += $coeff;
            } else {
                $toutesNotesSaisies = false;
            }

            $lignesResultats[] = [
                'codeec'        => $codeEc,
                'nomec'         => $nomEc,
                'coefficient'   => $coeff,
                'note'          => $noteVal,
                'note_ponderee' => $hasNote ? round($noteVal * $coeff, 2) : null,
            ];
        }

        $moyenneGenerale = ($toutesNotesSaisies && $sommeCoeffs > 0)
            ? round($sommePonderee / $sommeCoeffs, 2)
            : null;

        $statutResultat = 'En cours';
        if ($toutesNotesSaisies && $moyenneGenerale !== null) {
            $statutResultat = $moyenneGenerale >= 10.0 ? 'Admis' : 'Non Admis';
        }

        return view('gestionnaire/gestionnaire_centre/eleves/notes', [
            'immutilisateur'  => $session->get('immutilisateur'),
            'nom'             => $session->get('nom'),
            'prenoms'         => $session->get('prenoms'),
            'centre'          => [
                'NOMCENTRE' => $eleve['NOMCENTRE'] ?? ($currentUser['NOMCENTRE'] ?? 'Mon Centre'),
            ],
            'eleve'           => $eleve,
            'lignesResultats' => $lignesResultats,
            'nbTotalEc'       => count($ecs),
            'nbNotesSaisies'  => $nbNotesSaisies,
            'toutesSaisies'   => $toutesNotesSaisies,
            'sommeCoeffs'     => $sommeCoeffs,
            'moyenneGenerale' => $moyenneGenerale,
            'statutResultat'  => $statutResultat,
        ]);
    }

    public function pdf($matricule)
    {
        $session = session();
        if (!$session->get('logged_in')) {
            return redirect()->to('/login');
        }

        $userModel = new UtilisateurModel();
        $currentUser = $userModel->find($session->get('immutilisateur'));
        $codeCentre = $currentUser['CODECENTRE'] ?? null;

        $db = \Config\Database::connect();
        $matDecoded = urldecode((string) $matricule);

        $builder = $db->table('ELEVEMAITRE');
        $builder->select('ELEVEMAITRE.*, CLASSE.NOMCLASSE, CLASSE.CODESECTION, SECTION.NOMSECTION, CENTRE.NOMCENTRE');
        $builder->join('CLASSE', 'CLASSE.CODECLASSE = ELEVEMAITRE.CODECLASSE', 'left');
        $builder->join('SECTION', 'SECTION.CODESECTION = CLASSE.CODESECTION', 'left');
        $builder->join('CENTRE', 'CENTRE.CODECENTRE = CLASSE.CODECENTRE', 'left');
        $builder->where('ELEVEMAITRE.MATRICULEELEVE', $matDecoded);

        if ($codeCentre) {
            $builder->where('CLASSE.CODECENTRE', $codeCentre);
        }

        $eleve = $builder->get()->getRowArray();
        if (!$eleve) {
            return redirect()->to('/centre/eleves')->with('error', 'Élève-maître introuvable dans votre centre.');
        }

        $codeSection = $eleve['CODESECTION'] ?? null;
        $ecs = [];
        if (!empty($codeSection)) {
            $ecs = $db->table('ELEMCONST')
                ->select('ELEMCONST.*')
                ->join('SUIVRE', 'SUIVRE.CODEEC = ELEMCONST.CODEEC', 'inner')
                ->where('SUIVRE.CODESECTION', $codeSection)
                ->orderBy('ELEMCONST.NOMEC', 'ASC')
                ->get()
                ->getResultArray();
        }

        $notesRows = $db->table('AVOIRNOTE')
            ->select('CODEEC, VALEURNOTE')
            ->where('MATRICULEELEVE', $matDecoded)
            ->get()
            ->getResultArray();

        $notesParEc = [];
        foreach ($notesRows as $nr) {
            $notesParEc[(string) $nr['CODEEC']] = $nr['VALEURNOTE'];
        }

        $lignesResultats = [];
        $toutesNotesSaisies = !empty($ecs);
        $sommePonderee = 0.0;
        $sommeCoeffs = 0.0;
        $nbNotesSaisies = 0;

        foreach ($ecs as $ec) {
            $codeEc = (string) ($ec['CODEEC'] ?? '');
            $nomEc = (string) ($ec['NOMEC'] ?? $codeEc);

            $coeff = 1.0;
            foreach (['COEFFICIENT', 'COEFF', 'COEF', 'POIDS'] as $colCoeff) {
                if (isset($ec[$colCoeff]) && is_numeric($ec[$colCoeff]) && (float) $ec[$colCoeff] > 0) {
                    $coeff = (float) $ec[$colCoeff];
                    break;
                }
            }

            $hasNote = isset($notesParEc[$codeEc]) && $notesParEc[$codeEc] !== null && $notesParEc[$codeEc] !== '';
            $noteVal = $hasNote ? round((float) $notesParEc[$codeEc], 2) : null;

            if ($hasNote) {
                $nbNotesSaisies++;
                $sommePonderee += ($noteVal * $coeff);
                $sommeCoeffs += $coeff;
            } else {
                $toutesNotesSaisies = false;
            }

            $lignesResultats[] = [
                'codeec'        => $codeEc,
                'nomec'         => $nomEc,
                'coefficient'   => $coeff,
                'note'          => $noteVal,
                'note_ponderee' => $hasNote ? round($noteVal * $coeff, 2) : null,
            ];
        }

        $moyenneGenerale = ($toutesNotesSaisies && $sommeCoeffs > 0)
            ? round($sommePonderee / $sommeCoeffs, 2)
            : null;

        $statutResultat = 'En cours';
        if ($toutesNotesSaisies && $moyenneGenerale !== null) {
            $statutResultat = $moyenneGenerale >= 10.0 ? 'Admis' : 'Non Admis';
        }

        $html = view('gestionnaire/gestionnaire_centre/eleves/releve_pdf', [
            'centre'          => [
                'NOMCENTRE' => $eleve['NOMCENTRE'] ?? ($currentUser['NOMCENTRE'] ?? 'Mon Centre'),
            ],
            'eleve'           => $eleve,
            'lignesResultats' => $lignesResultats,
            'nbTotalEc'       => count($ecs),
            'nbNotesSaisies'  => $nbNotesSaisies,
            'sommeCoeffs'     => $sommeCoeffs,
            'sommePonderee'   => round($sommePonderee, 2),
            'moyenneGenerale' => $moyenneGenerale,
            'statutResultat'  => $statutResultat,
        ]);

        $options = new \Dompdf\Options();
        $options->set('isRemoteEnabled', false);
        $options->set('defaultFont', 'DejaVu Sans');

        $dompdf = new \Dompdf\Dompdf($options);
        $dompdf->loadHtml($html, 'UTF-8');
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();

        $safeMat = preg_replace('/[^A-Za-z0-9_-]+/', '_', $matDecoded);
        $filename = 'releve_notes_' . $safeMat . '_' . date('Ymd') . '.pdf';

        return $this->response
            ->setHeader('Content-Type', 'application/pdf')
            ->setHeader('Content-Disposition', 'attachment; filename="' . $filename . '"')
            ->setBody($dompdf->output());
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

        $classes = $this->getClassesAvecSection($db, $codeCentre);
        $matriculeGenere = $this->genererMatriculeEleve($db);

        return view('gestionnaire/gestionnaire_centre/eleves/create', [
            'immutilisateur'  => $session->get('immutilisateur'),
            'nom'             => $session->get('nom'),
            'prenoms'         => $session->get('prenoms'),
            'centre'          => $centre,
            'classes'         => $classes,
            'matriculeGenere' => $matriculeGenere,
        ]);
    }

    public function store()
    {
        $session = session();
        if (!$session->get('logged_in')) {
            return redirect()->to('/login');
        }

        $db = \Config\Database::connect();
        $actorIm = (string) ($session->get('immutilisateur') ?? '');

        $matricule   = trim((string) ($this->request->getPost('matriculeeleve') ?? ''));
        $codeClasse  = trim((string) ($this->request->getPost('codeclasse') ?? ''));
        $numCin      = preg_replace('/\D+/', '', (string) ($this->request->getPost('numcineleve') ?? ''));
        $nom         = trim((string) ($this->request->getPost('nomeleve') ?? ''));
        $prenoms     = trim((string) ($this->request->getPost('prenomeleve') ?? ''));
        $dateNais    = trim((string) ($this->request->getPost('datenaissance') ?? ''));
        $lieuNais    = trim((string) ($this->request->getPost('lieunaissance') ?? ''));
        $sexe        = trim((string) ($this->request->getPost('sexe') ?? ''));
        $nationalite = trim((string) ($this->request->getPost('nationalite') ?? ''));
        $bachelier   = $this->request->getPost('est_bachelier') ? 1 : 0;
        $adresse     = trim((string) ($this->request->getPost('adresseeleve') ?? ''));
        $telephone   = trim((string) ($this->request->getPost('telephoneeleve') ?? ''));

        $champsManquants = [];
        if ($codeClasse === '')  $champsManquants[] = "Classe d'affectation";
        if ($nom === '')         $champsManquants[] = 'Nom';
        if ($prenoms === '')     $champsManquants[] = 'Prénoms';
        if ($numCin === '')      $champsManquants[] = 'N° CIN';
        if ($dateNais === '')    $champsManquants[] = 'Date de naissance';
        if ($lieuNais === '')    $champsManquants[] = 'Lieu de naissance';
        if ($sexe === '')        $champsManquants[] = 'Sexe';
        if ($nationalite === '') $champsManquants[] = 'Nationalité';
        if ($adresse === '')     $champsManquants[] = 'Adresse';
        if ($telephone === '')   $champsManquants[] = 'Téléphone';

        if (!empty($champsManquants)) {
            return redirect()->back()->withInput()->with(
                'error',
                'Veuillez renseigner tous les champs obligatoires. Informations manquantes : ' . implode(', ', $champsManquants) . '.'
            );
        }

        $birthDate = new \DateTime($dateNais);
        $today = new \DateTime('today');
        $age = $birthDate->diff($today)->y;
        if ($age < 18) {
            return redirect()->back()->withInput()->with('error', 'L\'élève doit avoir au moins 18 ans pour être enregistré.');
        }

        if (strlen($numCin) !== 12) {
            return redirect()->back()->withInput()->with('error', 'Le numéro CIN doit comporter exactement 12 chiffres.');
        }

        if (
            $matricule === '' ||
            strlen($matricule) > 10 ||
            $db->table('ELEVEMAITRE')->where('MATRICULEELEVE', $matricule)->countAllResults() > 0
        ) {
            $matricule = $this->genererMatriculeEleve($db);
        }

        if ($this->cinExisteDeja($db, $numCin)) {
            return redirect()->back()->withInput()->with('error', 'Ce numéro CIN est déjà attribué à une personne enregistrée.');
        }

        if ($this->telephoneExisteDeja($db, $telephone)) {
            return redirect()->back()->withInput()->with('error', 'Ce numéro de téléphone est déjà attribué à une autre personne.');
        }

        $data = [
            'MATRICULEELEVE' => $matricule,
            'CODECLASSE'     => $codeClasse,
            'NUMCINELEVE'    => $numCin,
            'NOMELEVE'       => $nom,
            'PRENOMELEVE'    => $prenoms,
            'DATENAISSANCE'  => $dateNais,
            'LIEUNAISSANCE'  => $lieuNais,
            'SEXE'           => $sexe,
            'NATIONALITE'    => $nationalite,
            'EST_BACHELIER'  => $bachelier,
            'ADRESSEELEVE'   => $adresse,
            'TELEPHONEELEVE' => $telephone,
            'STATUTEXAMEN'   => 'Autorisé',
            'STATUTFINAL'    => 'En cours',
            'CUMULABSENCE'   => 0.00,
        ];

        if ($db->fieldExists('ACTIF', 'ELEVEMAITRE')) {
            $data['ACTIF'] = 1;
        }

        $db->table('ELEVEMAITRE')->insert($data);

        $this->enregistrerLog(
            $db,
            $actorIm,
            "Création de l'élève-maître : {$matricule} ({$nom} {$prenoms}) - CIN : {$numCin} - Classe : {$codeClasse}"
        );

        return redirect()->to('/centre/eleves')->with('success', 'Élève enregistré avec succès.');
    }

    public function edit($matricule)
    {
        $session = session();
        if (!$session->get('logged_in')) {
            return redirect()->to('/login');
        }

        $db = \Config\Database::connect();
        $matDecoded = urldecode((string) $matricule);
        $eleve = $db->table('ELEVEMAITRE')->where('MATRICULEELEVE', $matDecoded)->get()->getRowArray();

        if (!$eleve) {
            return redirect()->to('/centre/eleves')->with('error', 'Élève introuvable.');
        }

        $userModel = new UtilisateurModel();
        $currentUser = $userModel->find($session->get('immutilisateur'));
        $codeCentre = $currentUser['CODECENTRE'] ?? null;

        $centre = $codeCentre
            ? $db->table('CENTRE')->where('CODECENTRE', $codeCentre)->get()->getRowArray()
            : null;

        $classes = $this->getClassesAvecSection($db, $codeCentre);

        return view('gestionnaire/gestionnaire_centre/eleves/edit', [
            'immutilisateur' => $session->get('immutilisateur'),
            'nom'            => $session->get('nom'),
            'prenoms'        => $session->get('prenoms'),
            'eleve'          => $eleve,
            'centre'         => $centre,
            'classes'        => $classes,
        ]);
    }

    public function update($matricule)
    {
        $session = session();
        if (!$session->get('logged_in')) {
            return redirect()->to('/login');
        }

        $db = \Config\Database::connect();
        $actorIm = (string) ($session->get('immutilisateur') ?? '');
        $matDecoded = urldecode((string) $matricule);

        $codeClasse  = trim((string) ($this->request->getPost('codeclasse') ?? ''));
        $numCin      = preg_replace('/\D+/', '', (string) ($this->request->getPost('numcineleve') ?? ''));
        $nom         = trim((string) ($this->request->getPost('nomeleve') ?? ''));
        $prenoms     = trim((string) ($this->request->getPost('prenomeleve') ?? ''));
        $dateNais    = trim((string) ($this->request->getPost('datenaissance') ?? ''));
        $lieuNais    = trim((string) ($this->request->getPost('lieunaissance') ?? ''));
        $sexe        = trim((string) ($this->request->getPost('sexe') ?? ''));
        $nationalite = trim((string) ($this->request->getPost('nationalite') ?: 'Malagasy'));
        $bachelier   = $this->request->getPost('est_bachelier') ? 1 : 0;
        $adresse     = trim((string) ($this->request->getPost('adresseeleve') ?? ''));
        $telephone   = trim((string) ($this->request->getPost('telephoneeleve') ?? ''));
        $statutEx    = trim((string) ($this->request->getPost('statutexamen') ?? 'Autorisé'));
        $statutFin   = trim((string) ($this->request->getPost('statutfinal') ?? 'En cours'));

        if ($dateNais !== '') {
            $birthDate = new \DateTime($dateNais);
            $today = new \DateTime('today');
            $age = $birthDate->diff($today)->y;
            if ($age < 18) {
                return redirect()->back()->withInput()->with('error', 'L\'élève doit avoir au moins 18 ans.');
            }
        }

        if ($numCin === '' || strlen($numCin) !== 12) {
            return redirect()->back()->withInput()->with('error', 'Le numéro CIN doit comporter exactement 12 chiffres.');
        }

        if ($this->cinExisteDeja($db, $numCin, $matDecoded)) {
            return redirect()->back()->withInput()->with('error', 'Ce numéro CIN est déjà attribué à une autre personne.');
        }

        if ($telephone !== '' && $this->telephoneExisteDeja($db, $telephone, $matDecoded)) {
            return redirect()->back()->withInput()->with('error', 'Ce numéro de téléphone est déjà attribué à une autre personne.');
        }

        $data = [
            'CODECLASSE'     => $codeClasse,
            'NUMCINELEVE'    => $numCin,
            'NOMELEVE'       => $nom,
            'PRENOMELEVE'    => $prenoms,
            'DATENAISSANCE'  => $dateNais ?: null,
            'LIEUNAISSANCE'  => $lieuNais,
            'SEXE'           => $sexe,
            'NATIONALITE'    => $nationalite,
            'EST_BACHELIER'  => $bachelier,
            'ADRESSEELEVE'   => $adresse,
            'TELEPHONEELEVE' => $telephone,
            'STATUTEXAMEN'   => $statutEx,
            'STATUTFINAL'    => $statutFin,
        ];

        $db->table('ELEVEMAITRE')->where('MATRICULEELEVE', $matDecoded)->update($data);

        $this->enregistrerLog($db, $actorIm, "Modification de l'élève-maître : {$matDecoded} ({$nom} {$prenoms})");

        return redirect()->to('/centre/eleves')->with('success', 'Informations de l\'élève mises à jour avec succès.');
    }

    public function toggleStatus($matricule)
    {
        $session = session();
        if (!$session->get('logged_in')) {
            return redirect()->to('/login');
        }

        $db = \Config\Database::connect();
        $actorIm = (string) ($session->get('immutilisateur') ?? '');
        $matDecoded = urldecode((string) $matricule);

        $eleve = $db->table('ELEVEMAITRE')->where('MATRICULEELEVE', $matDecoded)->get()->getRowArray();
        if (!$eleve) {
            return redirect()->to('/centre/eleves')->with('error', 'Élève introuvable.');
        }

        $nomComplet = trim(($eleve['NOMELEVE'] ?? '') . ' ' . ($eleve['PRENOMELEVE'] ?? ''));

        if ($db->fieldExists('ACTIF', 'ELEVEMAITRE')) {
            $nouvelEtat = ((int) ($eleve['ACTIF'] ?? 1)) === 1 ? 0 : 1;
            $db->table('ELEVEMAITRE')->where('MATRICULEELEVE', $matDecoded)->update(['ACTIF' => $nouvelEtat]);
            $libelleAction = $nouvelEtat === 1 ? 'Activation' : 'Désactivation';
            $messageFlash  = $nouvelEtat === 1
                ? "L'élève {$nomComplet} ({$matDecoded}) a été activé."
                : "L'élève {$nomComplet} ({$matDecoded}) a été désactivé.";
        } else {
            $estActif = ($eleve['STATUTEXAMEN'] ?? 'Autorisé') !== 'Disqualifié';
            $nouveauStatut = $estActif ? 'Disqualifié' : 'Autorisé';
            $db->table('ELEVEMAITRE')->where('MATRICULEELEVE', $matDecoded)->update(['STATUTEXAMEN' => $nouveauStatut]);
            $libelleAction = $estActif ? 'Désactivation' : 'Activation';
            $messageFlash  = $estActif
                ? "L'élève {$nomComplet} ({$matDecoded}) a été désactivé."
                : "L'élève {$nomComplet} ({$matDecoded}) a été activé.";
        }

        $this->enregistrerLog(
            $db,
            $actorIm,
            "{$libelleAction} de l'élève-maître : {$matDecoded} ({$nomComplet})"
        );

        return redirect()->to('/centre/eleves')->with('success', $messageFlash);
    }

    private function genererMatriculeEleve($db): string
    {
        $prefixe = 'E' . date('y');

        $existants = $db->table('ELEVEMAITRE')
            ->select('MATRICULEELEVE')
            ->like('MATRICULEELEVE', $prefixe, 'after')
            ->get()
            ->getResultArray();

        $maxNum = 0;
        foreach ($existants as $row) {
            $mat = (string) ($row['MATRICULEELEVE'] ?? '');
            if (str_starts_with($mat, $prefixe)) {
                $suffixe = substr($mat, strlen($prefixe));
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
            $candidat = substr($prefixe . str_pad((string) $maxNum, 4, '0', STR_PAD_LEFT), 0, 10);
            $existe = $db->table('ELEVEMAITRE')
                ->where('MATRICULEELEVE', $candidat)
                ->countAllResults() > 0;
        } while ($existe);

        return $candidat;
    }

    private function getClassesAvecSection($db, $codeCentre): array
    {
        $builder = $db->table('CLASSE')
            ->select('CLASSE.*, SECTION.NOMSECTION')
            ->join('SECTION', 'SECTION.CODESECTION = CLASSE.CODESECTION', 'left');

        if ($codeCentre) {
            $builder->where('CLASSE.CODECENTRE', $codeCentre);
        }

        return $builder->orderBy('CLASSE.NOMCLASSE', 'ASC')->get()->getResultArray();
    }

    private function cinExisteDeja($db, string $numCin, ?string $excludeMatricule = null): bool
    {
        $cleanCin = preg_replace('/\D+/', '', $numCin);
        if ($cleanCin === '') {
            return false;
        }

        $builderEleve = $db->table('ELEVEMAITRE')
            ->where("REPLACE(NUMCINELEVE, ' ', '')", $cleanCin);
        if ($excludeMatricule !== null) {
            $builderEleve->where('MATRICULEELEVE !=', $excludeMatricule);
        }
        if ($builderEleve->countAllResults() > 0) {
            return true;
        }

        if ($db->tableExists('FORMATEUR') && $db->fieldExists('NUMCINFORM', 'FORMATEUR')) {
            $existeForm = $db->table('FORMATEUR')
                ->where("REPLACE(NUMCINFORM, ' ', '')", $cleanCin)
                ->countAllResults() > 0;
            if ($existeForm) {
                return true;
            }
        }

        return false;
    }

    private function telephoneExisteDeja($db, string $telephone, ?string $excludeMatricule = null): bool
    {
        $cleanTel = preg_replace('/[\s\.\-\(\)]+/', '', trim($telephone));
        if ($cleanTel === '') {
            return false;
        }

        $builderEleve = $db->table('ELEVEMAITRE')
            ->where("REPLACE(REPLACE(REPLACE(TELEPHONEELEVE, ' ', ''), '-', ''), '.', '')", $cleanTel);
        if ($excludeMatricule !== null) {
            $builderEleve->where('MATRICULEELEVE !=', $excludeMatricule);
        }
        if ($builderEleve->countAllResults() > 0) {
            return true;
        }

        if ($db->tableExists('FORMATEUR') && $db->fieldExists('TELEPHONEFORM', 'FORMATEUR')) {
            $existeForm = $db->table('FORMATEUR')
                ->where("REPLACE(REPLACE(REPLACE(TELEPHONEFORM, ' ', ''), '-', ''), '.', '')", $cleanTel)
                ->countAllResults() > 0;
            if ($existeForm) {
                return true;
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

        if ($db->tableExists('AUDIT_LOG')) {
            $db->table('AUDIT_LOG')->insert([
                'IMMUTILISATEUR' => $immUtilisateur,
                'ACTION'         => trim($action),
                'DATEACTION'     => date('Y-m-d H:i:s'),
            ]);
        }
    }
}